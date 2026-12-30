<?php
/**
 * cek-kompresa.php — Panel Kesehatan Instalasi (v1.16.0)
 * =====================================================
 * Alat diagnostik mandiri bila situs tampil kosong / produk tidak muncul.
 *
 * CARA PAKAI (di browser):
 *   https://domainanda.com/cek-kompresa.php?kunci=BUAYA2026
 *   Jalankan ulang seeding (aman, resumable, tanpa duplikat):
 *   https://domainanda.com/cek-kompresa.php?kunci=BUAYA2026&reseed=1
 *
 * WAJIB DIHAPUS setelah masalah selesai (cPanel → File Manager → Delete).
 */

http_response_code(200);
@ini_set('display_errors', '1');
@set_time_limit(0);
@ini_set('memory_limit', '512M');
error_reporting(E_ALL);

$kunci = 'BUAYA2026';
if (($_GET['kunci'] ?? '') !== $kunci) {
    http_response_code(403);
    exit('<h2 style="font-family:sans-serif">403 — tambahkan <code>?kunci=BUAYA2026</code> di URL</h2>');
}

header('Content-Type: text/html; charset=utf-8');
echo '<pre style="font:14px/1.7 monospace;max-width:960px;margin:2rem auto;white-space:pre-wrap">';
echo "<h2>KOMPRESA — Cek Kesehatan Instalasi (v1.16.0)</h2>";

/* ---------- 1. PHP & ekstensi ---------- */
echo '<b>1) PHP &amp; Ekstensi</b>' . PHP_EOL;
echo 'PHP            : ' . PHP_VERSION
    . (version_compare(PHP_VERSION, '8.2.0', '>=') ? '  ✅ (≥ 8.2 — sesuai cPanel)' : '  ❌ WAJIB PHP ≥ 8.2!')
    . PHP_EOL;
foreach (['pdo_mysql' => 'MySQL (produksi)', 'pdo_sqlite' => 'SQLite (demo)',
          'mbstring' => 'mbstring', 'gd' => 'GD (gambar)', 'json' => 'json'] as $ext => $ket) {
    printf('%-14s : %s (%s)' . PHP_EOL, $ext,
        extension_loaded($ext) ? '✅ ada' : '❌ TIDAK ADA',
        $ket);
}
unset($ext, $ket);

$ROOT = __DIR__;

/* ---------- 2. File & izin ---------- */
echo PHP_EOL . '<b>2) File &amp; Izin</b>' . PHP_EOL;
printf('config.php     : %s' . PHP_EOL, is_file("$ROOT/config.php")
    ? 'ada ✅' : 'BELUM ADA — jalankan install.php dulu');
printf('data/ writable : %s' . PHP_EOL, is_writable("$ROOT/data")
    ? 'ya ✅' : 'TIDAK ❌ → chmod 755 rekursif (bisa via fix-kompresa.php)');

/* ---------- 3. File seed (sumber 739 produk) ---------- */
echo PHP_EOL . '<b>3) File data/seed/ (sumber 739 produk)</b>' . PHP_EOL;
$wajib = ['products.json', 'brands.json', 'categories.json', 'articles.json',
          'pages.json', 'faqs.json', 'testimonials.json'];
foreach ($wajib as $f) {
    $p = "$ROOT/data/seed/$f";
    printf('%-18s : %s' . PHP_EOL, $f, is_file($p)
        ? sprintf('ada ✅ (%.1f MB)', @filesize($p) / 1048576)
        : 'HILANG ❌ → upload dari repo folder data/seed/');
}
unset($f, $p);

/* ---------- 4. Database ---------- */
echo PHP_EOL . '<b>4) Database</b>' . PHP_EOL;
if (!is_file("$ROOT/config.php")) {
    echo "config.php belum ada → laporan DB dilewati. Jalankan install.php dulu." . PHP_EOL;
    echo PHP_EOL . '<i>Hapus file ini setelah selesai (File Manager).</i>' . PHP_EOL;
    echo '</pre>';
    exit;
}

try {
    require "$ROOT/app/bootstrap.php";

    echo 'Driver         : ' . db_driver() . PHP_EOL;
    $prd = 0;
    foreach (['products', 'categories', 'brands', 'articles', 'pages', 'faqs', 'testimonials'] as $t) {
        try {
            $n = (int)db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
            printf('%-14s : %d baris' . PHP_EOL, $t, $n);
            if ($t === 'products') {
                $prd = $n;
            }
        } catch (Throwable) {
            printf('%-14s : tabel tidak ada ❌' . PHP_EOL, $t);
        }
    }
    unset($t, $n);

    echo PHP_EOL . ($prd > 0
        ? "✅ Database berisi $prd produk — situs seharusnya tampil. Browser masih kosong? Hard refresh (Ctrl+F5) / clear cache."
        : "❌ 0 produk di database. Jalankan reseed lewat link di bawah.") . PHP_EOL;

    /* ---------- 4b. CARI PRODUK: kenapa tidak tampil? (v1.11.0) ---------- */
    $cari = trim((string)($_GET['cari'] ?? ''));
    echo PHP_EOL . '<b>4b) Cari Produk — kenapa halamannya tidak tampil?</b>' . PHP_EOL;
    echo '<form method="get" style="margin:.6rem 0">'
        . '<input type="hidden" name="kunci" value="' . htmlspecialchars($kunci) . '">'
        . '<input type="text" name="cari" value="' . htmlspecialchars($cari) . '" placeholder="slug / SKU / nama produk" '
        . 'style="min-width:320px;padding:7px 10px;border-radius:8px;border:1px solid #ccc;font:14px monospace"> '
        . '<button type="submit" style="padding:7px 16px;border-radius:8px;font-weight:700;cursor:pointer">🔍 Cari</button></form>';
    if ($cari !== '') {
        try {
            $pdoC = db();
            $stC = $pdoC->prepare('SELECT id, sku, slug, name_id, published, published_at, images, availability, category_id FROM products
                WHERE slug = ? OR sku = ? OR name_id LIKE ? ORDER BY id LIMIT 8');
            $stC->execute([$cari, $cari, "%{$cari}%"]);
            $rowsC = $stC->fetchAll();
            if (!$rowsC) {
                echo "❌ <b>Tidak ada satu pun baris cocok</b> di tabel products untuk \""
                    . htmlspecialchars($cari) . "\"." . PHP_EOL
                    . "→ Artinya produk <b>belum pernah tersimpan</b>: form simpan sempat gagal "
                    . "(gambar tidak valid di v1.10.0 lama membuat seluruh simpan di-abort), "
                    . "atau browser terputus sebelum klik Simpan. Buat ulang produknya — sejak v1.11.0 simpan TIDAK bisa gagal karena gambar." . PHP_EOL;
            } else {
                foreach ($rowsC as $rC) {
                    $urlC = '/produk/' . $rC['slug'];
                    echo '<b>#' . (int)$rC['id'] . ' ' . htmlspecialchars($rC['name_id'])
                        . '</b> — SKU <code>' . htmlspecialchars($rC['sku'] ?: '-') . '</code>' . PHP_EOL;
                    if ((int)$rC['published'] !== 1) {
                        echo "   ⛔ Status: <b>DRAFT (published=0)</b> — wajar 404. Buka Admin → Edit produk → centang ✅ Published → Simpan." . PHP_EOL;
                    } elseif (trim((string)$rC['published_at']) !== '' && (strtotime($rC['published_at']) ?: 0) > time()) {
                        echo '   🕒 Status: <b>TERJADWAL</b> — published_at = ' . htmlspecialchars($rC['published_at'])
                            . ' (masa depan). Produk baru tampil otomatis saat waktunya tiba. Geser jadwalnya jika ingin langsung tayang.' . PHP_EOL;
                    } else {
                        echo '   ✅ Status tayang OK — harusnya 200. Bila masih 404: hard refresh / cek slug persisnya.' . PHP_EOL;
                    }
                    $imgsC = json_decode((string)$rC['images'], true);
                    echo '   Gambar: ' . (is_array($imgsC) && $imgsC
                        ? count($imgsC) . ' file — ' . htmlspecialchars((string)$imgsC[0])
                        : 'KOSONG → katalog memakai placeholder.webp') . PHP_EOL;
                    echo '   URL persis: <a href="' . htmlspecialchars($urlC) . '">' . htmlspecialchars($urlC) . '</a>' . PHP_EOL
                        . '<span style="color:#888">' . str_repeat('-', 60) . '</span>' . PHP_EOL;
                }
            }
            $dCnt = (int)$pdoC->query('SELECT COUNT(*) FROM products WHERE published = 0')->fetchColumn();
            $sCnt = (int)$pdoC->query("SELECT COUNT(*) FROM products WHERE published = 1 AND published_at IS NOT NULL
                AND published_at != '' AND published_at > '" . date('c') . "'")->fetchColumn();
            echo "Ringkasan DB: {$dCnt} produk draft · {$sCnt} produk terjadwal." . PHP_EOL;
        } catch (Throwable $eC) {
            echo '❌ Cari gagal: ' . htmlspecialchars($eC->getMessage()) . PHP_EOL;
        }
    }

    /* ---------- 5. Reseed ---------- */
    if (($_GET['reseed'] ?? '') === '1') {
        echo PHP_EOL . '<b>5) Reseed diminta — menjalankan (resumable, aman)...</b>' . PHP_EOL;
        try {
            save_setting('seed_done', '');
            $stats = seed_data();
            echo 'Hasil: ' . htmlspecialchars(json_encode($stats, JSON_UNESCAPED_UNICODE)) . PHP_EOL;
            if (empty($stats['errors']) && empty($stats['missing'])) {
                save_setting('seed_done', KOMPRESA_VERSION);
                echo '✅ Seeding LENGKAP — ' . (int)$stats['db']['products']
                    . ' produk di database. Buka situs Anda; bila masih kosong, hard refresh (Ctrl+F5).' . PHP_EOL;
            } else {
                echo '⚠️ Belum lengkap — lihat "missing"/"errors" di atas (biasanya data/seed tidak lengkap).'
                    . ' Request berikutnya akan otomatis melanjutkan.' . PHP_EOL;
            }
        } catch (Throwable $e) {
            echo '❌ Reseed gagal: ' . htmlspecialchars($e->getMessage()) . PHP_EOL;
        }
        unset($stats, $e);
    } else {
        echo PHP_EOL . '👉 Jalankan ulang seeding: '
            . '<a href="?kunci=BUAYA2026&amp;reseed=1">?kunci=BUAYA2026&amp;reseed=1</a> (aman, tidak membuat duplikat)' . PHP_EOL;
    }

    /* ---------- 6. Log error terakhir ---------- */
    $log = "$ROOT/data/logs/php-error.log";
    if (is_file($log)) {
        echo PHP_EOL . '<b>6) 15 baris terakhir data/logs/php-error.log</b>' . PHP_EOL;
        $lines = @file($log, FILE_IGNORE_NEW_LINES) ?: [];
        echo htmlspecialchars(implode(PHP_EOL, array_slice($lines, -15))) . PHP_EOL;
    } else {
        echo PHP_EOL . '<b>6)</b> Belum ada log error (data/logs/php-error.log) — kabar baik.' . PHP_EOL;
    }
} catch (Throwable $e) {
    echo '❌ Database gagal dibuka: ' . htmlspecialchars($e->getMessage()) . PHP_EOL;
    echo '→ Cek kredensial MySQL di config.php (nama DB &amp; user cPanel wajib berprefix, mis. usercp_kompresa).' . PHP_EOL;
}

echo PHP_EOL . '<i>⚠️ Hapus file ini setelah selesai (cPanel → File Manager → Delete).</i>' . PHP_EOL;
echo '</pre>';
