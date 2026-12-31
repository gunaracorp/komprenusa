<?php
/**
 * KOMPRESA CMS — Data widget panel admin (v1.24.0 «KASUARI EMAS»)
 * ------------------------------------------------------------
 * Sumber data untuk widget AdminLTE/Gentelella di dasbor & kerangka admin:
 * tren, audit terbaru, dokumen penjualan, jadwal publikasi, kalender mini,
 * Kesehatan Sistem, Tugas (todo per-admin), dan menu notifikasi topbar.
 *
 * Semua query prepared / LIMIT di-inline dari int yang disaring (kompatibel
 * MySQL native prepares), kompatibel SQLite (tanpa fungsi tanggal SQL vendor).
 * Dimuat hanya oleh admin/index.php — storefront tidak memakai file ini.
 */

declare(strict_types=1);

/* doc_items()/doc_total()/rupiah() dipakai widget dokumen — file ini TIDAK dimuat
   bootstrap (hanya dimuat malas di rute PDF), jadi wajib dimuat eksplisit di sini:
   tanpa ini dasbor 500 begitu ada dokumen penjualan. */
require_once __DIR__ . '/docs_pdf.php';

/* ================= Ikon SVG admin ================= */

/**
 * Ikon SVG inline khusus admin (24×24, stroke currentColor) — melengkapi
 * icon_svg() di helpers.php dengan nama-nama yang belum ada. Menggantikan emoji
 * UI yang bisa rusak jadi "?" pada sebagian font/hosting (pola v1.9.2).
 */
function a_icon(string $name, string $class = 'ic'): string
{
    static $I = [
        'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'layers'    => '<path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 13 9 5 9-5"/>',
        'star'      => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2l1.1-6.2L3 9.6l6.2-.9L12 3z"/>',
        'image'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-5-5-9 10"/>',
        'chart'     => '<path d="M3 3v18h18"/><path d="m7 15 4-5 3 3 5-7"/>',
        'list'      => '<path d="M8 6h13M8 12h13M8 18h13"/><circle cx="3.5" cy="6" r="1"/><circle cx="3.5" cy="12" r="1"/><circle cx="3.5" cy="18" r="1"/>',
        'database'  => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
        'download'  => '<path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 20h16"/>',
        'upload'    => '<path d="M12 15V3"/><path d="m7 8 5-5 5 5"/><path d="M4 20h16"/>',
        'bell'      => '<path d="M6 9a6 6 0 0 1 12 0c0 5 2 6 2 6H4s2-1 2-6z"/><path d="M10 19a2 2 0 0 0 4 0"/>',
        'help'      => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .8-1 1.5v.7"/><path d="M12 17h.01"/>',
        'kanban'    => '<rect x="3" y="3" width="5" height="18" rx="1"/><rect x="9.5" y="3" width="5" height="12" rx="1"/><rect x="16" y="3" width="5" height="8" rx="1"/>',
        'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'activity'  => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/>',
        'alert'     => '<path d="M12 3 2.5 20h19L12 3z"/><path d="M12 10v4M12 17h.01"/>',
        'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c3 3.5 3 14 0 18M12 3c-3 3.5-3 14 0 18"/>',
        'monitor'   => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M9 21h6M12 17v4"/>',
        'minus'     => '<path d="M5 12h14"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'maximize'  => '<path d="M9 4H4v5M15 4h5v5M9 20H4v-5M15 20h5v-5"/>',
        'x'         => '<path d="M6 6l12 12M18 6 6 18"/>',
        'moon'      => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>',
        'sun'       => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2.5M12 19v2.5M2.5 12H5M19 12h2.5M5.3 5.3l1.8 1.8M16.9 16.9l1.8 1.8M18.7 5.3l-1.8 1.8M7.1 16.9l-1.8 1.8"/>',
        'logout'    => '<path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5"/><path d="m15 7 5 5-5 5M20 12H9"/>',
        'sliders'   => '<path d="M4 7h9M19 7h1M4 12h3M13 12h7M4 17h11M21 17h-1"/><circle cx="16" cy="7" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="17" r="2"/>',
        'refresh'   => '<path d="M20 11a8 8 0 1 0 .5 4"/><path d="M20 4v7h-7"/>',
        'link'      => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1.2 1.2"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1.2-1.2"/>',
        'bag'       => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'trend-up'  => '<path d="m3 16 6-6 4 4 8-8"/><path d="M15 6h6v6"/>',
        'trend-down'=> '<path d="m3 8 6 6 4-4 8 8"/><path d="M15 18h6v-6"/>',
        'heatmap'   => '<path d="M4 20h16"/><path d="M7 20c-2-3-2-6 1-8 4-2.5 3-5 1-7"/><path d="M12 20c-2-4 2-6 2-9"/><path d="M17 20c-1.5-2-1-4 .5-5.5"/>',
        'seo'       => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/><path d="M7.5 12.5 10 9l2.5 2 1.5-2.5"/>',
        'doc'       => '<path d="M14 2.5H7a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7.5l-5-5z"/><path d="M14 2.5v5h5"/><path d="M8.5 13h7M8.5 16.5h5"/>',
        'chevron'   => '<path d="m9 6 6 6-6 6"/>',
        'sidebar'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><path d="M9 10h6M9 13.5h6M9 17h4"/>',
        'key'       => '<circle cx="8" cy="15" r="4.5"/><path d="m11.5 11.5 8-8M16 7l2.5 2.5M13.5 9.5 16 12"/>',
        'eye'       => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
        'inbox'     => '<path d="M3 12h5l1.5 2.5h5L16 12h5"/><path d="M5.5 5h13l2.5 7v6.5a1 1 0 0 1-1 1h-16a1 1 0 0 1-1-1V19z"/>',
        'users'     => '<circle cx="9" cy="8.5" r="3.5"/><path d="M2.5 20c.6-3.3 3.4-5.5 6.5-5.5s5.9 2.2 6.5 5.5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 6.6M18 15c2 .6 3.3 2.3 3.6 5"/>',
        'save'      => '<path d="M5 3h11l4 4v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M8 3v5h7V3"/><rect x="8" y="13" width="8" height="5" rx="1"/>',
        'wifi'      => '<path d="M2.5 8.5a14 14 0 0 1 19 0M5.5 12a10 10 0 0 1 13 0M8.5 15.5a5 5 0 0 1 7 0"/><circle cx="12" cy="19" r="1.2"/>',
    ];
    if (isset($I[$name])) {
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" aria-hidden="true">' . $I[$name] . '</svg>';
    }
    return icon_svg($name, $class);   /* nama lama (box, mail, cog, user…) → ikon storefront */
}

/* ================= Tren & KPI ================= */

/** Tren N hari terakhir (<= 30) — baris: ['d','pv','e404','msg'] */
function aw_trend(int $days = 30): array
{
    /* admin_trend_30() mengembalikan [tanggal => [pv,e404,msg]] — tanggal ada di
       KUNCI array, jadi di sini dinormalkan menjadi baris berisi kunci 'd' juga. */
    $days = max(1, min(30, $days));
    $out = [];
    foreach (array_slice(admin_trend_30(), -$days, null, true) as $d => $r) {
        $out[] = ['d' => (string)$d, 'pv' => (int)($r['pv'] ?? 0), 'e404' => (int)($r['e404'] ?? 0), 'msg' => (int)($r['msg'] ?? 0)];
    }
    return $out;
}

/** Persentase perubahan separuh-akhir vs separuh-awal (null bila pembanding 0) */
function aw_delta(array $rows, string $key): ?float
{
    $n = count($rows);
    if ($n < 2) {
        return null;
    }
    $half = intdiv($n, 2);
    $a = array_slice($rows, 0, $half);
    $b = array_slice($rows, $half);
    $sum = fn(array $r) => (float)array_sum(array_map(fn($x) => (float)($x[$key] ?? 0), $r));
    $sa = $sum($a);
    $sb = $sum($b);
    return $sa > 0 ? round(($sb - $sa) / $sa * 100, 1) : null;
}

/** Ringkasan N hari: total + persentase vs periode sebelumnya (untuk kartu KPI) */
function aw_visit_kpi(int $days = 7): array
{
    $all = visits_series($days * 2);
    $cur = array_slice($all, -$days);
    $prev = array_slice($all, 0, max(0, count($all) - $days));
    $sumU = fn(array $r) => (float)array_sum(array_map(fn($x) => (float)($x['u'] ?? 0), $r));
    $pu = $sumU($prev);
    return [
        'series' => array_map(fn($r) => (float)$r['u'], $cur),
        'pv'     => (int)array_sum(array_map(fn($r) => (float)($r['pv'] ?? 0), $cur)),
        'u'      => (int)$sumU($cur),
        'delta'  => $pu > 0 ? round(($sumU($cur) - $pu) / $pu * 100, 1) : null,
    ];
}

/* ================= Feed / daftar ringkas ================= */

function aw_recent_audit(int $limit = 6): array
{
    try {
        return db()->query('SELECT user_name, action, entity, entity_id, detail, created_at FROM audit_log
            ORDER BY id DESC LIMIT ' . max(1, min(20, $limit)))->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

/** Kalimat aktivitas untuk feed/timeline (HTML aman — sudah di-escape):
 *  "memperbarui produk #12 <span class=muted>SPK-001</span>" */
function aw_activity_sentence(array $log): string
{
    $verb = [
        'login' => 'masuk ke panel', 'logout' => 'keluar dari panel', 'logout-idle' => 'sesi berakhir (idle)',
        'create' => 'menambahkan', 'update' => 'memperbarui', 'delete' => 'menghapus', 'duplikat' => 'menduplikasi',
        'duplicate' => 'menduplikasi', 'status' => 'mengubah status', 'import' => 'mengimpor', 'export' => 'mengekspor',
        'backup' => 'membuat backup', 'bulk' => 'menyunting massal', 'restore' => 'memulihkan', 'regen' => 'men-regenerate thumbnail',
        'permission-fix' => 'memperbaiki izin file', 'todo-add' => 'menambahkan tugas', 'todo-done' => 'menyelesaikan tugas',
        'todo-undo' => 'membuka ulang tugas',
    ];
    $entity = ['products' => 'produk', 'articles' => 'artikel', 'pages' => 'halaman', 'categories' => 'kategori', 'brands' => 'merek',
        'faqs' => 'FAQ', 'testimonials' => 'testimoni', 'banners' => 'banner', 'bundles' => 'bundling', 'documents' => 'dokumen penjualan',
        'media' => 'media', 'users' => 'pengguna', 'settings' => 'pengaturan', 'user' => 'akun', 'redirects' => 'redirect',
        'branches' => 'gudang', 'seo' => 'SEO', 'contact_messages' => 'pesan', 'customers' => 'reseller', 'admin_todos' => 'tugas'];
    $action = (string)($log['action'] ?? '');
    $v = $verb[$action] ?? null;
    $e = $entity[(string)($log['entity'] ?? '')] ?? (string)($log['entity'] ?? '');
    $id = (int)($log['entity_id'] ?? 0);
    $detail = trim((string)($log['detail'] ?? ''));
    if ($v === null) {
        return 'aksi <code>' . e($action) . '</code> pada ' . e($e) . ($id ? ' #' . $id : '')
            . ($detail !== '' ? ' — ' . e(excerpt_of($detail, 60)) : '');
    }
    if (in_array($action, ['login', 'logout', 'logout-idle'], true)) {
        return e($v);
    }
    return e($v) . ' ' . e($e) . ($id && $e !== 'tugas' ? ' #' . $id : '')
        . ($detail !== '' ? ' <span class="muted">' . e(excerpt_of($detail, 60)) . '</span>' : '');
}

/** Waktu relatif berbahasa Indonesia dari string ISO/UNIX */
function aw_rel(string|int|null $ts): string
{
    $t = is_int($ts) ? $ts : (int)strtotime((string)$ts);
    if ($t <= 0) {
        return '—';
    }
    $s = time() - $t;
    if ($s < 45) {
        return 'baru saja';
    }
    if ($s < 3600) {
        return intdiv($s, 60) . ' mnt lalu';
    }
    if ($s < 86400) {
        return intdiv($s, 3600) . ' jam lalu';
    }
    if ($s < 7 * 86400) {
        return intdiv($s, 86400) . ' hari lalu';
    }
    return date('d M Y', $t);
}

function aw_recent_messages(int $limit = 5): array
{
    try {
        return db()->query('SELECT id, name, subject, message, phone, lang, is_read, created_at FROM contact_messages
            ORDER BY id DESC LIMIT ' . max(1, min(20, $limit)))->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

/** Statistik dokumen penjualan bulan berjalan + total */
function aw_doc_stats(): array
{
    $out = ['month' => 0, 'total' => 0, 'revenue' => 0.0, 'count7' => 0, 'delta' => null];
    try {
        $q = fn(string $sql) => (int)(db()->query($sql)->fetch()['n'] ?? 0);
        $m = date('Y-m');
        $out['total'] = $q('SELECT COUNT(*) n FROM documents');
        $out['month'] = $q("SELECT COUNT(*) n FROM documents WHERE substr(tanggal,1,7) = '" . $m . "'");
        $d7 = date('Y-m-d', time() - 6 * 86400);
        $st = db()->prepare('SELECT tanggal, items FROM documents WHERE tanggal >= ? ORDER BY tanggal DESC LIMIT 400');
        $st->execute([$d7]);
        $thisW = 0;
        foreach ($st->fetchAll() as $r) {
            $thisW++;
            $out['revenue'] += (float)(doc_total(doc_items($r)) ?? 0);
        }
        $out['count7'] = $thisW;
        $p7 = date('Y-m-d', time() - 13 * 86400);
        $st = db()->prepare('SELECT COUNT(*) n FROM documents WHERE tanggal >= ? AND tanggal < ?');
        $st->execute([$p7, $d7]);
        $prev = (int)($st->fetch()['n'] ?? 0);
        $out['delta'] = $prev > 0 ? round(($thisW - $prev) / $prev * 100, 1) : null;
    } catch (Throwable) {
    }
    return $out;
}

function aw_recent_docs(int $limit = 6): array
{
    try {
        $rows = db()->query('SELECT id, jenis, nomor, tanggal, customer, customer_phone, status, items, updated_at, created_at
            FROM documents ORDER BY id DESC LIMIT ' . max(1, min(20, $limit)))->fetchAll();
    } catch (Throwable) {
        return [];
    }
    foreach ($rows as &$r) {
        $r['total'] = doc_total(doc_items($r));
    }
    unset($r);
    return $rows;
}

/** Hitungan konten lain untuk kartu KPI */
function aw_content_counts(): array
{
    $out = ['articles' => 0, 'pages' => 0, 'faqs' => 0, 'testimonials' => 0, 'bundles' => 0, 'media' => 0];
    foreach (array_keys($out) as $t) {
        try {
            $out[$t] = (int)(db()->query('SELECT COUNT(*) n FROM ' . $t)->fetch()['n'] ?? 0);
        } catch (Throwable) {
            $out[$t] = 0;
        }
    }
    return $out;
}

/* ================= Jadwal publikasi & kalender ================= */

function aw_scheduled_products(int $limit = 6): array
{
    try {
        $st = db()->prepare("SELECT id, name_id, sku, published_at FROM products
            WHERE published = 1 AND published_at IS NOT NULL AND published_at != '' AND published_at > ?
            ORDER BY published_at ASC LIMIT " . max(1, min(30, $limit)));
        $st->execute([date('c')]);
        return $st->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

function aw_scheduled_count(): int
{
    try {
        $st = db()->prepare("SELECT COUNT(*) n FROM products WHERE published = 1 AND published_at IS NOT NULL
            AND published_at != '' AND published_at > ?");
        $st->execute([date('c')]);
        return (int)($st->fetch()['n'] ?? 0);
    } catch (Throwable) {
        return 0;
    }
}

function aw_draft_count(): int
{
    try {
        return (int)(db()->query('SELECT COUNT(*) n FROM products WHERE published = 0')->fetch()['n'] ?? 0);
    } catch (Throwable) {
        return 0;
    }
}

/**
 * Kalender mini (AdminLTE "Calendar" widget / Gentelella calendar):
 * grid satu bulan + penanda per hari (produk terjadwal, dokumen penjualan).
 * @param string $ym "YYYY-MM" tervalidasi
 */
function aw_calendar(?string $ym): array
{
    $now = time();
    $cur = date('Y-m', $now);
    if (!is_string($ym) || !preg_match('~^(\d{4})-(0[1-9]|1[0-2])$~', $ym, $mm)
        || abs(strtotime($ym . '-01') - strtotime($cur . '-01')) > 370 * 86400) {
        $ym = $cur;
    }
    $ts = strtotime($ym . '-01') ?: $now;
    $days = (int)date('t', $ts);
    $sched = array_fill(1, $days, 0);   // produk terjadwal terbit pada tanggal itu
    $docs = array_fill(1, $days, 0);    // dokumen penjualan bertanggal itu
    $like = $ym . '-%';
    try {
        $st = db()->prepare("SELECT published_at FROM products WHERE published = 1 AND published_at IS NOT NULL
            AND published_at != '' AND published_at LIKE ? ORDER BY published_at LIMIT 500");
        $st->execute([$like]);
        foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $d) {
            $k = (int)substr((string)$d, 8, 2);
            if (isset($sched[$k])) {
                $sched[$k]++;
            }
        }
        $st = db()->prepare('SELECT tanggal FROM documents WHERE tanggal LIKE ? LIMIT 500');
        $st->execute([$like]);
        foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $d) {
            $k = (int)substr((string)$d, 8, 2);
            if (isset($docs[$k])) {
                $docs[$k]++;
            }
        }
    } catch (Throwable) {
    }
    return [
        'ym' => $ym, 'title' => date('F Y', $ts), 'days' => $days,
        'firstDow' => (int)date('N', $ts) - 1,          // 0 = Senin
        'prev' => date('Y-m', strtotime($ym . '-01') - 2 * 86400),
        'next' => date('Y-m', strtotime($ym . '-01') + ($days + 1) * 86400),
        'today' => $ym === $cur ? (int)date('j') : 0,
        'sched' => $sched,
        'docs' => $docs,
        'isCur' => $ym === $cur,
    ];
}

/** Jumlah produk TERLACAK yang stoknya ≤ 5 unit (produk tanpa baris stok tidak dihitung) */
function aw_low_stock_tracked(int $threshold = 5): int
{
    try {
        $st = db()->prepare('SELECT COUNT(*) n FROM (SELECT ps.product_id FROM product_stock ps
            JOIN products p ON p.id = ps.product_id AND p.published = 1
            GROUP BY ps.product_id HAVING SUM(ps.qty) <= ?) x');
        $st->execute([$threshold]);
        return (int)($st->fetch()['n'] ?? 0);
    } catch (Throwable) {
        return 0;
    }
}

/* ================= Kesehatan Sistem (Gentelella "system health") ================= */

function aw_ini_bytes(string $v): int
{
    $v = trim($v);
    if ($v === '' || $v === '-1') {
        return -1;
    }
    if (preg_match('~^(\d+(?:\.\d+)?)\s*([kmg]?)i?b?$~i', $v, $m)) {
        $mul = ['' => 1, 'k' => 1024, 'm' => 1048576, 'g' => 1073741824][strtolower($m[2])] ?? 1;
        return (int)round((float)$m[1] * $mul);
    }
    return (int)$v;
}

function aw_fmt_bytes(float $b): string
{
    if ($b >= 1073741824) {
        return number_format($b / 1073741824, 1, ',', '.') . ' GB';
    }
    if ($b >= 1048576) {
        return number_format($b / 1048576, 1, ',', '.') . ' MB';
    }
    if ($b >= 1024) {
        return number_format($b / 1024, 0, ',', '.') . ' KB';
    }
    return number_format($b, 0, ',', '.') . ' B';
}

/** Jumlah event error 24 jam terakhir dari data/logs/app.log (JSONL) — baca ekor saja */
function aw_recent_errors(int $hours = 24): int
{
    $f = KOMPRESA_ROOT . '/data/logs/app.log';
    if (!is_file($f) || !is_readable($f)) {
        return 0;
    }
    $cut = date('c', time() - $hours * 3600);
    $n = 0;
    try {
        $h = fopen($f, 'rb');
        if (!$h) {
            return 0;
        }
        $size = filesize($f);
        $chunk = 262144;
        fseek($h, max(0, $size - $chunk));
        $tail = (string)fread($h, $chunk);
        fclose($h);
        foreach (explode("\n", $tail) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] !== '{') {
                continue;
            }
            $j = json_decode($line, true);
            if (is_array($j) && (string)($j['ts'] ?? '') >= $cut) {
                $n++;
            }
        }
    } catch (Throwable) {
    }
    return $n;
}

/**
 * Berkas backup terbaru di folder backups/ → [nama, umur hari, size] atau null.
 * Waktu backup dibaca dari stempel pada nama berkas (kompresa-*-YYYYMMDD-HHMMSS.*,
 * pola tools/backup_cron.php) — BUKAN mtime, karena git reset --hard saat deploy
 * mengubah mtime berkas lama sehingga backup lama tampak "baru".
 */
function aw_last_backup(): ?array
{
    $dir = KOMPRESA_ROOT . '/backups';
    if (!is_dir($dir)) {
        return null;
    }
    $best = null;
    $bestT = 0;
    try {
        foreach (scandir($dir) ?: [] as $f) {
            $p = $dir . '/' . $f;
            if (is_file($p) && preg_match('~\.(sql|sqlite|gz|zip)$~i', $f) && str_starts_with($f, 'kompresa')) {
                $t = preg_match('~(\d{4})(\d{2})(\d{2})-(\d{2})(\d{2})(\d{2})~', $f, $m)
                    ? (int)strtotime("{$m[1]}-{$m[2]}-{$m[3]} {$m[4]}:{$m[5]}:{$m[6]}")
                    : (int)filemtime($p);
                if ($t > $bestT) {
                    $bestT = $t;
                    $best = $f;
                }
            }
        }
    } catch (Throwable) {
    }
    return $best ? ['name' => $best, 'ts' => $bestT, 'age' => (int)floor((time() - $bestT) / 86400), 'size' => filesize($dir . '/' . $best)] : null;
}

/**
 * Uji "gambar unggahan dilayani web server" — v1.24.3 (insiden 403: data/.htaccess
 * "Require all denied" tanpa pengecualian membuat SEMUA gambar unggahan 403 di storefront
 * sejak v1.4.0; tak terlihat di uji lokal karena php -S mengabaikan .htaccess).
 *  1) Analisis statis .htaccess — murah & deterministik: penolakan menyeluruh tanpa allow-list.
 *  2) Uji HTTP loopback ke satu gambar unggahan (cache 15 menit). Hasil yang tak pasti
 *     (bot-protection/WAF, loopback diblokir) dilaporkan 'info' — bukan alarm palsu.
 *  @return array{status: string, value: string, hint: string}
 */
function aw_upload_check(): array
{
    $read = static fn(string $p): string => is_file($p) ? (string)file_get_contents($p) : '';
    $htData = $read(KOMPRESA_ROOT . '/data/.htaccess');
    $htUp   = $read(KOMPRESA_ROOT . '/data/uploads/.htaccess');
    /* Bagian data/.htaccess yang aktif pada server dengan mod_rewrite (sebelum blok "tanpa mod_rewrite") */
    $active = (string)explode('<IfModule !mod_rewrite.c>', $htData, 2)[0];
    $active = (string)preg_replace('~<FilesMatch\b[^>]*>.*?</FilesMatch>~s', '', $active);   /* penolakan per ekstensi bukan penolakan menyeluruh */
    $denyAll    = (bool)preg_match('~^\s*(Require all denied|Deny from all)\s*$~mi', $active);
    $allowList  = str_contains($active, 'uploads/');
    $childGrant = (bool)preg_match('~^\s*(Require all granted|Allow from all)\s*$~mi', $htUp);
    if ($denyAll && !$allowList && !$childGrant) {
        return ['status' => 'bad', 'value' => 'ditolak .htaccess', 'hint' => 'data/.htaccess menolak seluruh folder data/ tanpa pengecualian data/uploads/ — SEMUA gambar unggahan 403 di storefront. Perbarui data/.htaccess & data/uploads/.htaccess dari repo (v1.24.3+).'];
    }

    $cached = cache_get('health_upload');
    if (is_array($cached)) {
        return $cached;
    }
    $path = '';
    try {
        $row = db()->query("SELECT images FROM products WHERE published = 1 AND images LIKE '%/data/uploads/%' ORDER BY id DESC LIMIT 1")->fetch();
        if (is_array($row)) {
            foreach ((json_decode((string)$row['images'], true) ?: []) as $im) {
                if (is_string($im) && preg_match('~^/data/uploads/.+\.(webp|jpe?g|png|gif)$~i', $im)) {
                    $path = $im;
                    break;
                }
            }
        }
    } catch (Throwable) {
        $path = '';
    }
    /* Cache 15 menit; kegagalan menyimpan cache tidak boleh mengganggu dasbor. */
    $save = static function (array $r): array {
        try {
            cache_set('health_upload', $r, 900);
        } catch (Throwable) {
        }
        return $r;
    };
    if ($path === '') {
        return $save(['status' => 'info', 'value' => 'belum ada unggahan', 'hint' => 'uji otomatis dimulai setelah gambar pertama diunggah lewat admin']);
    }
    $code = 0;
    $ct = '';
    if (function_exists('curl_init')) {
        $ch = curl_init(base_url() . $path);
        curl_setopt_array($ch, [
            CURLOPT_TIMEOUT => 6,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 2,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; KOMPRESA-CMS-HealthCheck)',
            CURLOPT_WRITEFUNCTION => static fn($h, string $d): int => (int)strlen($d),   /* isi dibuang */
        ]);
        @curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $ct   = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);
    }
    $isImg = str_starts_with(strtolower($ct), 'image/');
    if ($code === 200 && $isImg) {
        $r = ['status' => 'ok', 'value' => 'dilayani (200)', 'hint' => basename($path) . ' terjangkau lewat HTTP — gambar unggahan tampil di storefront'];
    } elseif ($code === 403) {
        $r = ['status' => 'bad', 'value' => 'DITOLAK (403)', 'hint' => 'web server menolak gambar unggahan — periksa data/.htaccess (tidak boleh menolak data/uploads/), lalu Media → Perbaiki izin (folder 755, file 644)'];
    } elseif ($code === 404) {
        $r = ['status' => 'bad', 'value' => 'file hilang (404)', 'hint' => basename($path) . ' tercatat di produk tetapi tidak ada di data/uploads — unggah ulang gambarnya'];
    } elseif ($code === 0) {
        $r = ['status' => 'info', 'value' => 'tak bisa diuji', 'hint' => 'server tidak dapat meminta URL situsnya sendiri (loopback) — buka satu gambar unggahan di browser untuk memastikan'];
    } else {
        $r = ['status' => 'info', 'value' => 'HTTP ' . $code . ' (' . trim((string)strtok($ct, ';')) . ')', 'hint' => 'dijawab halaman non-gambar (bot-protection/WAF) — tak dapat disimpulkan dari dalam server; buka satu gambar unggahan di browser'];
    }
    return $save($r);
}

/**
 * Pemeriksaan kesehatan: PHP, ekstensi, izin folder, gambar unggahan, disk, batas upload,
 * log error, database, backup, konfigurasi. Status: ok | warn | bad | info.
 */
function aw_health(): array
{
    $checks = [];
    $add = function (string $label, string $status, string $value, string $hint = '', string $href = '', string $key = '') use (&$checks): void {
        $checks[] = ['label' => $label, 'status' => $status, 'value' => $value, 'hint' => $hint, 'href' => $href, 'key' => $key];
    };

    /* PHP */
    $ver = PHP_VERSION;
    $verSt = version_compare($ver, '8.2', '>=') ? 'ok' : (version_compare($ver, '8.0', '>=') ? 'warn' : 'bad');
    $add('PHP', $verSt, $ver, $verSt === 'ok'
        ? 'versi yang diuji & disarankan README'
        : ($verSt === 'warn' ? 'bisa jalan, namun repo dilint & disarankan di PHP 8.2 — naikkan lewat cPanel → Select PHP Version'
            : 'di bawah minimum 8.0 — installer menolak'), '', 'php');

    /* Ekstensi */
    $need = [
        'mbstring' => ['teks 中文, slug, potong kutipan', 'bad'],
        'gd' => ['konversi WebP + thumbnail upload', 'bad'],
        'pdo' => ['koneksi database', 'bad'],
        'json' => ['API publik & cache', 'bad'],
        'openssl' => ['token acak aman (random_bytes)', 'bad'],
        'curl' => ['ping SEO & notifikasi Telegram', 'warn'],
        'zip' => ['opsional — arsip', 'info'],
    ];
    $need[db_driver() === 'mysql' ? 'pdo_mysql' : 'pdo_sqlite'] = ['driver ' . db_driver(), 'bad'];
    $missing = [];
    foreach ($need as $ext => [$why, $sev]) {
        if (!extension_loaded($ext)) {
            $missing[] = $ext;
            $add('Ekstensi ' . $ext, $sev === 'info' ? 'info' : ($sev === 'warn' ? 'warn' : 'bad'), 'TIDAK ada', 'diperlukan untuk ' . $why . ' — aktifkan lewat cPanel → Select PHP Version → Extensions');
        }
    }
    if (!$missing) {
        $add('Ekstensi PHP', 'ok', implode(', ', array_keys($need)), 'semua modul yang dipakai CMS tersedia');
    }

    /* Folder yang harus bisa ditulis */
    $dirs = ['data/uploads' => 'unggahan gambar (WebP/thumbnail)', 'data/logs' => 'log error terpusat', 'backups' => 'backup otomatis'];
    $allOk = true;
    $vals = [];
    foreach ($dirs as $d => $why) {
        $p = KOMPRESA_ROOT . '/' . $d;
        if (!is_dir($p)) {
            @mkdir($p, 0775, true);
        }
        if (!is_dir($p)) {
            $add('Folder ' . $d, 'bad', 'tidak ada', 'diperlukan untuk ' . $why . ' — buat folder ini (izin 755)');
            $allOk = false;
            continue;
        }
        if (!is_writable($p)) {
            $add('Folder ' . $d, 'bad', 'TIDAK bisa ditulis (' . substr(sprintf('%o', (int)@fileperms($p)), -3) . ')',
                'diperlukan untuk ' . $why . ' — cPanel File Manager → Change Permissions 755');
            $allOk = false;
            continue;
        }
        $vals[] = $d;
    }
    if ($allOk) {
        $add('Folder data', 'ok', implode(' · ', $vals), 'semua folder kerja bisa ditulis oleh PHP');
    }

    /* Gambar unggahan dilayani web server — v1.24.3 (lihat aw_upload_check()) */
    $upc = aw_upload_check();
    $add('Gambar unggahan', $upc['status'], $upc['value'], $upc['hint'], (string)u('/admin/media'), 'upload');

    /* Disk */
    $free = @disk_free_space(KOMPRESA_ROOT);
    $tot = @disk_total_space(KOMPRESA_ROOT);
    if ($free !== false && $tot !== false && $tot > 0) {
        $used = ($tot - $free) / $tot * 100;
        $add('Ruang disk', $used > 90 ? 'bad' : ($used > 75 ? 'warn' : 'ok'),
            aw_fmt_bytes((float)$free) . ' bebas', 'terpakai ' . round($used) . '% dari ' . aw_fmt_bytes((float)$tot)
            . ($used > 90 ? ' — hampir penuh, hapus backup/arsip lama' : ''));
    }

    /* Batas upload */
    $up = aw_ini_bytes((string)ini_get('upload_max_filesize'));
    $post = aw_ini_bytes((string)ini_get('post_max_size'));
    $upSt = $up < 0 ? 'ok' : ($up < 4 * 1048576 ? 'warn' : 'ok');
    $add('Batas unggah', $upSt, aw_fmt_bytes((float)$up) . ' / form ' . aw_fmt_bytes((float)$post),
        $upSt === 'warn' ? 'file gambar > ' . aw_fmt_bytes((float)$up) . ' ditolak & seluruh form 413 — naikkan ke 64M (MultiPHP INI Editor cPanel)'
            : 'upload_max_filesize / post_max_size', '', 'limit');
    $mem = aw_ini_bytes((string)ini_get('memory_limit'));
    if ($mem > 0) {
        $add('Memori PHP', $mem < 128 * 1048576 ? 'warn' : 'ok', aw_fmt_bytes((float)$mem), 'memory_limit — batch import/eksport 20K SKU aman di ≥ 128M');
    }

    /* Log error */
    $errN = aw_recent_errors(24);
    $add('Log error 24 jam', $errN === 0 ? 'ok' : ($errN < 10 ? 'warn' : 'bad'), number_format($errN) . ' event',
        $errN === 0 ? 'tidak ada error PHP/exception tercatat' : 'baca detail di Log Error', (string)u('/admin/logs'), 'logs');

    /* Database */
    if (db_driver() === 'mysql') {
        try {
            $v = (string)db()->query('SELECT VERSION()')->fetchColumn();
        } catch (Throwable) {
            $v = 'terhubung';
        }
        $add('Database MySQL', 'ok', $v, 'koneksi normal — kredensial dari config.php');
    } else {
        $p = cfg()['db']['sqlite_path'] ?? (KOMPRESA_ROOT . '/data/kompresa.sqlite');
        $add('Database SQLite', 'info', is_file($p) ? aw_fmt_bytes((float)filesize($p)) : 'baru',
            'mode demo/lokal — produksi sebaiknya MySQL (utf8mb4)', '', 'db');
    }

    /* Backup */
    $bk = aw_last_backup();
    if ($bk === null) {
        $add('Backup', 'warn', 'belum ada berkas', 'jadwalkan tools/backup_cron.php (cron harian)', (string)u('/admin/backup'), 'backup');
    } else {
        $add('Backup terakhir', $bk['age'] > 7 ? 'warn' : 'ok', $bk['name'],
            aw_fmt_bytes((float)$bk['size']) . ' · ' . $bk['age'] . ' hari lalu' . ($bk['age'] > 7 ? ' — jadwalkan tools/backup_cron.php (cron harian)' : ''),
            (string)u('/admin/backup'), 'backup');
    }

    /* Konfigurasi */
    $dbg = !empty(cfg()['debug']);
    $add('Mode debug', $dbg ? 'bad' : 'ok', $dbg ? 'NYALA' : 'mati', $dbg ? 'WAJIB false di production — warning PHP tampil ke pengunjung' : 'sesuai aturan production', '', 'cfg');
    $add('Lingkungan', KOMPRESA_APP_ENV === 'staging' ? 'info' : 'ok', KOMPRESA_APP_ENV,
        KOMPRESA_APP_ENV === 'staging' ? 'staging: seluruh halaman noindex' : 'production', '', 'env');
    $add('Versi CMS', 'info', KOMPRESA_VERSION . ' «' . KOMPRESA_CODENAME . '»', '', '', 'ver');

    $count = ['ok' => 0, 'warn' => 0, 'bad' => 0, 'info' => 0];
    foreach ($checks as $c) {
        $count[$c['status']] = ($count[$c['status']] ?? 0) + 1;
    }
    return ['checks' => $checks, 'count' => $count, 'disk_used' => ($free !== false && $tot !== false && $tot > 0) ? round(($tot - $free) / $tot * 100, 1) : 0.0];
}

/* ================= Tugas (todo) per admin ================= */

function todo_uid(): int
{
    return (int)($_SESSION['admin_id'] ?? 0);
}

function todo_list(): array
{
    if (todo_uid() <= 0) {
        return [];
    }
    try {
        $st = db()->prepare('SELECT id, text, done, created_at, done_at FROM admin_todos WHERE user_id = ?
            ORDER BY done ASC, id DESC LIMIT 100');
        $st->execute([todo_uid()]);
        return $st->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

function todo_open_count(): int
{
    if (todo_uid() <= 0) {
        return 0;
    }
    try {
        $st = db()->prepare('SELECT COUNT(*) n FROM admin_todos WHERE user_id = ? AND done = 0');
        $st->execute([todo_uid()]);
        return (int)($st->fetch()['n'] ?? 0);
    } catch (Throwable) {
        return 0;
    }
}

function todo_add(string $text): int
{
    $text = mb_substr(trim(preg_replace('~\s+~u', ' ', $text) ?? ''), 0, 300);
    if ($text === '' || todo_uid() <= 0) {
        return 0;
    }
    $st = db()->prepare('INSERT INTO admin_todos (user_id, text, done, created_at) VALUES (?, ?, 0, ?)');
    $st->execute([todo_uid(), $text, date('c')]);
    /* Id wajib dibaca SEBELUM audit() — audit() juga INSERT, sehingga
       lastInsertId() setelahnya adalah id audit_log, bukan id tugas. */
    $id = (int)db()->lastInsertId();
    audit('todo-add', 'admin_todos', $id, mb_substr($text, 0, 80));
    return $id;
}

function todo_set(int $id, int $done): bool
{
    if (todo_uid() <= 0) {
        return false;
    }
    $st = db()->prepare('UPDATE admin_todos SET done = ?, done_at = ? WHERE id = ? AND user_id = ?');
    $st->execute([$done ? 1 : 0, $done ? date('c') : null, $id, todo_uid()]);
    if ($st->rowCount() > 0) {
        audit($done ? 'todo-done' : 'todo-undo', 'admin_todos', $id);
    }
    return $st->rowCount() > 0;
}

function todo_delete(int $id): bool
{
    if (todo_uid() <= 0) {
        return false;
    }
    $st = db()->prepare('DELETE FROM admin_todos WHERE id = ? AND user_id = ?');
    $st->execute([$id, todo_uid()]);
    return $st->rowCount() > 0;
}

function todo_clear_done(): int
{
    if (todo_uid() <= 0) {
        return 0;
    }
    $st = db()->prepare('DELETE FROM admin_todos WHERE user_id = ? AND done = 1');
    $st->execute([todo_uid()]);
    return $st->rowCount();
}

/* ================= Menu notifikasi topbar (AdminLTE "notifications") ================= */

function aw_notifications(): array
{
    $items = [];
    try {
        $unread = (int)(db()->query('SELECT COUNT(*) n FROM contact_messages WHERE is_read = 0')->fetch()['n'] ?? 0);
        if ($unread > 0) {
            $last = db()->query('SELECT created_at FROM contact_messages WHERE is_read = 0 ORDER BY id DESC LIMIT 1')->fetch();
            $items[] = ['ico' => 'mail', 'cls' => 'nt-warn', 'text' => '<b>' . $unread . '</b> pesan masuk belum dibaca',
                'href' => (string)u('/admin/pesan', ['folder' => 'unread']), 'when' => aw_rel($last['created_at'] ?? null)];
        }
        $sched = aw_scheduled_count();
        if ($sched > 0) {
            $nx = aw_scheduled_products(1);
            $items[] = ['ico' => 'clock', 'cls' => 'nt-info', 'text' => '<b>' . $sched . '</b> produk menunggu jadwal terbit',
                'href' => (string)u('/admin/produk', ['status' => 'scheduled']), 'when' => 'terdekat: ' . date('d M Y H:i', strtotime((string)($nx[0]['published_at'] ?? '')) ?: time())];
        }
        $draft = aw_draft_count();
        if ($draft > 0) {
            $items[] = ['ico' => 'file', 'cls' => 'nt-info', 'text' => '<b>' . number_format($draft) . '</b> produk berstatus draf',
                'href' => (string)u('/admin/produk', ['status' => 'draft']), 'when' => 'belum tayang di katalog'];
        }
        $low = cache_get('notif_low');
        if ($low === null) {
            $low = aw_low_stock_tracked(5);
            cache_set('notif_low', $low, 300);
        }
        if ($low > 0) {
            $items[] = ['ico' => 'box', 'cls' => 'nt-warn', 'text' => 'Stok menipis: <b>' . $low . '</b> produk ≤ 5 unit',
                'href' => (string)u('/admin/gudang'), 'when' => 'cek & transfer antar gudang'];
        }
    } catch (Throwable) {
    }
    return $items;
}
