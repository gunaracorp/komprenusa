<?php
/**
 * fix-kompresa.php — PENYELAMAT IZIN cPanel (v1.0.2)
 * ============================================================
 * Memperbaiki folder/file berizin rusak (mis. 0000 dari zip lama)
 * yang membuat Extract selalu "Permission denied" dan tak bisa
 * dihapus lewat File Manager.
 *
 * CARA PAKAI (sekali jalan):
 *   1. Upload file ini ke folder instalasi (mis. public_html).
 *   2. Buka di browser:
 *        https://domainanda.com/fix-kompresa.php?kunci=BUAYA2026
 *      → chmod rekursif: folder 0755, file 0644 → Extract pasti bisa.
 *   3. (Opsional) Bersih total deployment lama sebelum extract:
 *        https://domainanda.com/fix-kompresa.php?kunci=BUAYA2026&purge=1
 *      → menghapus admin, app, assets, data, views, lang, routes,
 *        cron, tools, uploads, mini-services, install.php
 *   4. Script MENGHAPUS DIRINYA SENDIRI di akhir (aman).
 *
 * Catatan: file/folder milik user lain (bukan user cPanel) tak bisa
 * dibetulkan sendiri — daftarnya muncul di laporan; hubungi support
 * hosting bila ada.
 */

http_response_code(200);
@ini_set('display_errors', '1');
error_reporting(E_ALL);

$kunci = 'BUAYA2026';
if (($_GET['kunci'] ?? '') !== $kunci) {
    http_response_code(403);
    exit('<h2 style="font-family:sans-serif">403 — tambahkan <code>?kunci=BUAYA2026</code> di URL</h2>');
}

$root = __DIR__;
$purgeDirs = ['admin', 'app', 'assets', 'data', 'views', 'lang', 'routes',
              'cron', 'tools', 'uploads', 'mini-services'];
$purgeFiles = ['install.php', 'config.php', 'config-sample.php', 'router.php'];

$ok = $gagal = 0;
$gagalList = [];

function rrmdir(string $dir, array &$gagalList): bool {
    if (!is_dir($dir)) return true;
    // bebaskan izin dulu agar bisa dihapus walau tadinya 0000
    @chmod($dir, 0755);
    $items = @scandir($dir);
    if ($items === false) { $gagalList[] = $dir . ' (scandir gagal)'; return false; }
    foreach ($items as $it) {
        if ($it === '.' || $it === '..') continue;
        $p = $dir . '/' . $it;
        if (is_dir($p) && !is_link($p)) { rrmdir($p, $gagalList); }
        else { @chmod($p, 0644); if (!@unlink($p)) $gagalList[] = $p; }
    }
    return @rmdir($dir);
}

header('Content-Type: text/html; charset=utf-8');
echo '<pre style="font:14px/1.6 monospace;max-width:900px;margin:2rem auto">';
echo "<h2>KOMPRESA — Perbaikan Izin (fix-kompresa.php)</h2>";

/* 1. PURGE (opsional) */
if (isset($_GET['purge'])) {
    echo "<b>Mode PURGE — menghapus deployment lama…</b>\n";
    foreach ($purgeDirs as $d) {
        $p = "$root/$d";
        if (is_dir($p)) { echo rrmdir($p, $gagalList) ? "  ✔ hapus folder $d\n" : "  ✖ gagal hapus $d\n"; }
    }
    foreach ($purgeFiles as $f) {
        $p = "$root/$f";
        if (is_file($p)) { @chmod($p, 0644); echo @unlink($p) ? "  ✔ hapus file $f\n" : "  ✖ gagal hapus $f\n"; }
    }
    echo "\n";
}

/* 2. CHMOD REKURSIF — chmod dulu BARU scan (folder mode-0000 tak bisa dibaca
      isinya sebelum izinnya dibebaskan; RecursiveIterator biasa akan crash) */
function fixperm(string $dir, int &$ok, int &$gagal, array &$gagalList): void {
    if (!@chmod($dir, 0755)) { $gagal++; $gagalList[] = $dir; return; }
    $ok++;
    $items = @scandir($dir);
    if ($items === false) { $gagal++; $gagalList[] = $dir . ' (scandir)'; return; }
    foreach ($items as $it) {
        if ($it === '.' || $it === '..') continue;
        $p = $dir . '/' . $it;
        if (is_link($p)) continue;
        if (is_dir($p)) { fixperm($p, $ok, $gagal, $gagalList); }
        elseif (@chmod($p, 0644)) { $ok++; }
        else { $gagal++; $gagalList[] = $p; }
    }
}
echo "<b>chmod rekursif: folder → 0755, file → 0644…</b>\n";
$ok = $gagal = 0;
fixperm($root, $ok, $gagal, $gagalList);
echo "  ✔ $ok item dibetulkan" . ($gagal ? ", ✖ $gagal gagal" : ', 0 gagal') . "\n";

if ($gagalList) {
    echo "\n<b>Item yang tak bisa dibetulkan (milik user lain — perlu support hosting):</b>\n";
    foreach (array_slice($gagalList, 0, 30) as $g) echo "  - $g\n";
    if (count($gagalList) > 30) echo '  … +' . (count($gagalList) - 30) . " lainnya\n";
}

/* 3. SELF-DELETE */
echo "\n<b>Membersihkan diri…</b>\n";
echo @unlink(__FILE__) ? "  ✔ fix-kompresa.php dihapus dari server\n"
                       : "  ⚠ hapus manual fix-kompresa.php via File Manager\n";

echo "\n<b>SELESAI.</b> Sekarang:\n 1. cPanel → File Manager → Upload zip cms + 3 zip gambar\n"
   . " 2. Klik kanan zip → Extract (semua folder kini 0755)\n"
   . " 3. Buka domain → installer jalan otomatis\n</pre>";
