<?php
/** Dashboard admin — konsol v1.24.0 «KASUARI EMAS».
 *  Kartu KPI (AdminLTE small-box + sparkline Gentelella), grafik area SVG 7/30 hari,
 *  donat kategori, feed aktivitas, pesan, tugas, dokumen, kalender jadwal, dan
 *  Kesehatan Sistem (Gentelella "system health"). Widget admin-only disembunyikan
 *  untuk peran editor. Tanpa JS: semua widget tampil, grafik 30 hari terlihat. */
$isAdmin   = ($GLOBALS['__admin_role'] ?? 'admin') === 'admin';
$docs      = aw_doc_stats();
$cc        = aw_content_counts();
$vk        = aw_visit_kpi(7);
$trend30   = aw_trend(30);
$trend7    = array_slice($trend30, -7);
$schedN    = aw_scheduled_count();
$sched     = aw_scheduled_products(5);
$cal       = aw_calendar((string)($_GET['m'] ?? ''));
$todos     = todo_list();
$todoOpen  = todo_open_count();
$health    = aw_health();
$feed      = $isAdmin ? aw_recent_audit(6) : [];
$msgs      = $isAdmin ? aw_recent_messages(5) : [];
$recent    = $isAdmin ? aw_recent_docs(5) : [];
$nf        = fn(int|float $v) => number_format((float)$v, 0, ',', '.');
$sumPv7    = (int)array_sum(array_map(fn($r) => (float)$r['pv'], $trend7));
$sumMsg7   = (int)array_sum(array_map(fn($r) => (float)$r['msg'], $trend7));
$sum404_7  = (int)array_sum(array_map(fn($r) => (float)$r['e404'], $trend7));
$deltaPv   = aw_delta($trend30, 'pv');
$lbls      = fn(array $rows) => array_map(fn($r) => date('d/m', strtotime((string)$r['d'])), $rows);
$seriesOf  = fn(array $rows) => [
    ['label' => 'pageview', 'values' => array_map(fn($r) => (float)$r['pv'], $rows), 'cls' => 'ch-pv', 'fill' => true],
    ['label' => 'pesan', 'values' => array_map(fn($r) => (float)$r['msg'], $rows), 'cls' => 'ch-msg'],
    ['label' => '404', 'values' => array_map(fn($r) => (float)$r['e404'], $rows), 'cls' => 'ch-404'],
];
$deltaHtml = function (?float $d): string {
    if ($d === null || (float)$d === 0.0) {
        return '';
    }
    $up = $d > 0;
    return '<span class="kpi-delta ' . ($up ? 'up' : 'down') . '">' . ($up ? '↑' : '↓') . ' ' . e((string)abs((float)$d)) . '%</span>';
};
$maxPv     = max(array_map(fn($r) => (float)$r['pv'], $trend30) ?: [0.0]);$dow = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
?>
<div class="kpi">
    <?php /* 1. Produk */ ?>
    <a class="kpi-tile" href="<?= u('/admin/produk') ?>">
        <span class="kpi-ico"><?= a_icon('box') ?></span>
        <span class="kpi-num"><?= $nf($stats['products']) ?></span><span class="kpi-label"><?= e(t('a_products')) ?></span>
        <span class="kpi-sub"><?= $nf($stats['published']) ?> tayang · <?= $nf($stats['products'] - $stats['published']) ?> draf · <?= $nf($stats['brands']) ?> merek</span>
        <span class="kpi-foot">Kelola produk <span>→</span></span>
    </a>
    <?php if ($isAdmin): ?>
    <a class="kpi-tile <?= $stats['unread'] > 0 ? 'warn' : '' ?>" href="<?= u('/admin/pesan', $stats['unread'] > 0 ? ['folder' => 'unread'] : []) ?>">
        <span class="kpi-ico"><?= a_icon('inbox') ?></span>
        <span class="kpi-num"><?= $nf($stats['unread']) ?></span><span class="kpi-label"><?= e(t('a_unread_msgs')) ?></span>
        <span class="kpi-sub"><?= $nf($stats['messages']) ?> pesan masuk total</span>
        <span class="kpi-foot">Kotak masuk <span>→</span></span>
    </a>
    <?php endif; ?>
    <?php /* 3. Pengunjung hari ini + sparkline 7 hari */ ?>
    <a class="kpi-tile info" href="<?= u('/admin/pengunjung') ?>">
        <span class="kpi-ico"><?= a_icon('users') ?></span>
        <span class="kpi-num"><?= $nf($visitToday['uniq']) ?></span><span class="kpi-label">Pengunjung hari ini</span>
        <span class="kpi-sub"><?= $nf($visitToday['pv']) ?> pageview · <span class="a-dot ok" style="margin-right:-2px"></span> <?= $nf($visitToday['online']) ?> online</span>
        <span class="kpi-spark"><?= svg_sparkline($vk['series']) ?></span>
        <span class="kpi-foot"><span>7 hari: <?= $nf($vk['u']) ?> unik</span><?= $deltaHtml($vk['delta']) ?><span>→</span></span>
    </a>
    <?php if ($isAdmin): ?>
    <a class="kpi-tile good" href="<?= u('/admin/penjualan') ?>">
        <span class="kpi-ico"><?= a_icon('wallet') ?></span>
        <span class="kpi-num"><?= $nf($docs['count7']) ?></span><span class="kpi-label">Dokumen penjualan · 7 hari</span>
        <span class="kpi-sub"><?= $nf($docs['total']) ?> total · <?= $docs['revenue'] > 0 ? 'bernilai ' . e(rupiah($docs['revenue'])) : 'tanpa harga (penawaran)' ?></span>
        <span class="kpi-foot"><span><?= $nf($docs['month']) ?> bulan ini</span><?= $deltaHtml($docs['delta']) ?><span>→</span></span>
    </a>
    <?php endif; ?>
    <a class="kpi-tile <?= $schedN > 0 ? 'amber' : '' ?>" href="<?= u('/admin/produk', ['status' => 'scheduled']) ?>">
        <span class="kpi-ico"><?= a_icon('clock') ?></span>
        <span class="kpi-num"><?= $nf($schedN + aw_draft_count()) ?></span><span class="kpi-label">Belum tayang</span>
        <span class="kpi-sub"><?= $nf($schedN) ?> terjadwal · <?= $nf(aw_draft_count()) ?> draf</span>
        <span class="kpi-foot">Terjadwal <span>→</span></span>
    </a>
    <?php if ($isAdmin): ?>
    <a class="kpi-tile" href="<?= u('/admin') ?>#kesehatan">
        <span class="kpi-ico"><?= a_icon('activity') ?></span>
        <span class="kpi-num"><?= (int)($health['count']['bad'] ?? 0) ?></span><span class="kpi-label">Perlu diperbaiki</span>
        <span class="kpi-sub"><span class="a-dot ok" style="margin-right:-2px"></span> <?= (int)($health['count']['ok'] ?? 0) ?> sehat · <?= (int)($health['count']['warn'] ?? 0) ?> peringatan</span>
        <span class="kpi-foot">Kesehatan <span>→</span></span>
    </a>
    <?php else: ?>
    <a class="kpi-tile info" href="<?= u('/admin/media') ?>">
        <span class="kpi-ico"><?= a_icon('image') ?></span>
        <span class="kpi-num"><?= $nf($cc['media']) ?></span><span class="kpi-label"><?= e(t('a_media')) ?></span>
        <span class="kpi-sub">gambar di Media Hub — unggah, pilih, regenerasi thumbnail</span>
        <span class="kpi-foot">Buka Media Hub <span>→</span></span>
    </a>
    <?php endif; ?>
</div>

<div class="g12">
    <?php /* Grafik area: tab 7 / 30 hari (Gentelella chart-tabs) */ ?>
    <div class="panel card col-8" data-card="tren">
        <div class="chart-head">
            <div>
                <h2 style="margin:0">Aktivitas Kunjungan, Pesan & 404</h2>
                <div class="chart-kpi"><b><?= $nf(array_sum(array_map(fn($r) => (float)$r['pv'], $trend30))) ?></b> pageview · 30 hari
                    <small><?= $sumMsg7 ?> pesan & <?= $sum404_7 ?> halaman 404 minggu ini · puncak harian <b><?= $nf($maxPv) ?></b></small></div>
            </div>
            <div class="chart-tabs" role="tablist" aria-label="Rentang grafik">
                <button type="button" class="chart-tab" data-pane="tren7" role="tab" aria-selected="false">7 hari</button>
                <button type="button" class="chart-tab on" data-pane="tren30" role="tab" aria-selected="true">30 hari</button>
            </div>
        </div>
        <div class="chart-panes">
            <div class="chart-pane" id="tren7" role="tabpanel"><?= svg_area_chart($seriesOf($trend7), ['labels' => $lbls($trend7), 'title' => 'Tren 7 hari: pageview, pesan, 404', 'xEvery' => 1]) ?></div>
            <div class="chart-pane on" id="tren30" role="tabpanel"><?= svg_area_chart($seriesOf($trend30), ['labels' => $lbls($trend30), 'title' => 'Tren 30 hari: pageview, pesan, 404']) ?></div>
        </div>
        <p class="muted small"><span class="pill ok">pageview</span> <span class="pill" style="background:rgba(224,69,58,.14);color:#e0453a">pesan</span> <span class="pill warn">404</span>
            — arahkan kursor ke titik untuk nilai harian. <a href="<?= u('/admin/analitik') ?>">Analitik lengkap →</a></p>
    </div>

    <?php /* Donat kategori (AdminLTE "market share" / Gentelella donut) */ ?>
    <div class="panel card col-4" data-card="kategori">
        <h2>Produk per Kategori</h2>
        <?php
        $segs = [];
        foreach (array_slice($byCat, 0, 8) as $i => $bc) {
            $segs[] = ['n' => (int)$bc['n'], 'label' => (string)$bc['name'], 'cls' => 'ch-c' . ($i % 10 + 1)];
        } ?>
        <div class="donut-row">
            <div class="donut-fig"><?= svg_donut($segs, 'produk tayang', 'Donat produk per kategori') ?></div>
            <?= svg_legend($segs) ?>
        </div>
    </div>

    <?php if ($isAdmin): ?>
    <div class="panel card col-4" data-card="aktivitas">
        <h2>Aktivitas Terbaru</h2>
        <div class="feed tl">
            <?php if (!$feed): ?><p class="muted">Belum ada aktivitas tercatat.</p><?php endif; ?>
            <?php foreach ($feed as $i => $l): $ini = mb_strtoupper(mb_substr((string)$l['user_name'], 0, 2)); ?>
            <div class="feed-item">
                <span class="av" style="--av: hsl(<?= (crc32((string)$l['user_name']) % 360) ?> 60% 48%)"><?= e($ini) ?></span>
                <span class="feed-body"><b><?= e((string)$l['user_name']) ?></b> <?= aw_activity_sentence($l) ?></span>
                <span class="feed-time" title="<?= e(date('d M Y H:i', strtotime((string)$l['created_at']))) ?>"><?= e(aw_rel($l['created_at'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="feed-more" style="margin:12px 0 0"><a href="<?= u('/admin/audit') ?>">Log aktivitas lengkap →</a></p>
    </div>

    <div class="panel card col-4" data-card="pesan">
        <h2>Pesan Terbaru<?php if ($stats['unread'] > 0): ?> <span class="a-badge"><?= (int)$stats['unread'] ?> baru</span><?php endif; ?></h2>
        <?php if (!$msgs): ?><p class="muted">Belum ada pesan masuk.</p><?php else: ?>
        <div class="feed">
            <?php foreach ($msgs as $ms): $subj = (string)($ms['subject'] ?: $ms['message']); ?>
            <div class="feed-item" style="<?= $ms['is_read'] ? 'opacity:.72' : '' ?>">
                <span class="av" style="--av: hsl(<?= (crc32((string)$ms['name']) % 300) + 10 ?> 55% 42%)"><?= e(mb_strtoupper(mb_substr((string)$ms['name'], 0, 1))) ?></span>
                <span class="feed-body"><b><?= e((string)$ms['name']) ?></b> · <a href="<?= u('/admin/pesan') ?>"><?= e(excerpt_of($subj, 46)) ?></a>
                    <?php if (!$ms['is_read']): ?><span class="pill warn" style="margin-left:4px">baru</span><?php endif; ?></span>
                <span class="feed-time" title="<?= e(date('d M Y H:i', strtotime((string)$ms['created_at']))) ?>"><?= e(aw_rel($ms['created_at'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="feed-more" style="margin:12px 0 0"><a href="<?= u('/admin/pesan') ?>">Kotak masuk →</a></p>
        <?php endif; ?>
    </div>

    <div class="panel card col-4" data-card="dokumen">
        <h2>Dokumen Penjualan Terbaru</h2>
        <?php if (!$recent): ?><p class="muted">Belum ada dokumen — mulai dari <a href="<?= u('/admin/penjualan/baru') ?>">Surat Penawaran</a>.</p>
        <?php else: ?>
        <div class="a-scroll"><table class="a-table">
            <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $d): ?>
            <tr>
                <td><a href="<?= u('/admin/penjualan/edit/' . (int)$d['id']) ?>"><code><?= e((string)$d['nomor']) ?></code></a></td>
                <td><?= e(excerpt_of((string)$d['customer'], 22)) ?></td>
                <td><?= $d['total'] !== null ? '<b>' . e(rupiah((float)$d['total'])) . '</b>' : '<span class="muted">—</span>' ?></td>
                <td><span class="p-status p-st-<?= e((string)$d['status']) ?>"><?= e(ucfirst((string)$d['status'])) ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
        <p class="feed-more" style="margin:12px 0 0"><a href="<?= u('/admin/penjualan') ?>">Semua dokumen →</a> · <a href="<?= u('/admin/penjualan/kanban') ?>">Papan Kanban</a></p>
    </div>

    <div class="panel card col-4" data-card="agenda">
        <div class="cal-head">
            <span class="cal-title"><?= e($cal['title']) ?></span>
            <span class="cal-nav">
                <a href="<?= u('/admin', ['m' => $cal['prev']]) ?>" aria-label="Bulan sebelumnya" title="Bulan sebelumnya">‹</a>
                <?php if (!$cal['isCur']): ?><a href="<?= u('/admin') ?>" aria-label="Kembali ke bulan ini" title="Kembali ke bulan ini" style="width:auto;padding:0 8px">Hari ini</a><?php endif; ?>
                <a href="<?= u('/admin', ['m' => $cal['next']]) ?>" aria-label="Bulan berikutnya" title="Bulan berikutnya">›</a>
            </span>
        </div>
        <div class="cal-grid" role="grid" aria-label="Kalender <?= e($cal['title']) ?>">
            <?php foreach ($dow as $d): ?><span class="cal-dow"><?= e($d) ?></span><?php endforeach; ?>
            <?php for ($i = 0; $i < $cal['firstDow']; $i++): ?><span class="cal-day cal-blank" aria-hidden="true"></span><?php endfor; ?>
            <?php for ($d = 1; $d <= $cal['days']; $d++): $s = (int)$cal['sched'][$d]; $k = (int)$cal['docs'][$d]; ?>
            <span class="cal-day<?= $d === $cal['today'] ? ' today' : '' ?>" role="gridcell" aria-label="<?= $d ?> <?= e($cal['title']) ?><?= $s ? ", {$s} produk terjadwal" : '' ?><?= $k ? ", {$k} dokumen" : '' ?>">
                <?= $d ?><?php if ($s): ?><span class="dot s" title="<?= $s ?> produk terjadwal terbit"></span><?php endif; ?><?php if ($k): ?><span class="dot d" title="<?= $k ?> dokumen penjualan"></span><?php endif; ?>
            </span>
            <?php endfor; ?>
        </div>
        <div class="cal-legend"><span><i></i>jadwal terbit produk</span><span><i class="d"></i>dokumen penjualan</span></div>
        <h2 style="font-size:.9rem;margin:10px 0 8px">Terbit Terdekat</h2>
        <?php if (!$sched): ?><p class="muted">Tidak ada produk yang menunggu jadwal — semua yang terbit sudah tayang.</p>
        <?php else: ?><ul class="sched-list">
            <?php foreach ($sched as $s): $t = strtotime((string)$s['published_at']) ?: time(); ?>
            <li><span class="when"><?= e(date('d M', $t)) ?></span><a class="what" href="<?= u('/admin/produk/edit/' . (int)$s['id']) ?>" title="<?= e(date('d M Y H:i', $t)) ?>"><?= e((string)$s['name_id']) ?></a></li>
            <?php endforeach; ?>
        </ul><p class="muted small" style="margin:8px 0 0"><a href="<?= u('/admin/produk', ['status' => 'scheduled']) ?>">Lihat semua terjadwal (<?= $nf($schedN) ?>) →</a></p>
        <?php endif; ?>
    </div>
    <?php endif; /* isAdmin */ ?>

    <div class="panel card col-4" data-card="tugas">
        <h2>Tugas Saya</h2>
        <div data-todo>
            <?php /* Daftar awal dari server; admin.js menambah form & aksi, lalu menyinkronkan semua kotak tugas */ ?>
            <ul class="todo-list">
                <?php if (!$todos): ?><li class="todo-empty">Belum ada tugas — tulis lalu Enter untuk mencatat hal yang perlu ditindaklanjuti (mis. restock, follow-up penawaran).</li><?php endif; ?>
                <?php foreach ($todos as $t): ?>
                <li class="todo-item<?= $t['done'] ? ' done' : '' ?>" data-id="<?= (int)$t['id'] ?>"><input type="checkbox" aria-label="Tandai selesai"<?= $t['done'] ? ' checked' : '' ?> disabled><span class="todo-text"><?= e($t['text']) ?></span><button type="button" class="todo-del" aria-label="Hapus tugas" disabled>×</button></li>
                <?php endforeach; ?>
            </ul>
            <div class="todo-foot"><span><b class="todo-open-n"><?= (int)$todoOpen ?></b> terbuka</span><button type="button" class="btn btn-ghost btn-sm" data-todo-clear>Bersihkan selesai</button></div>
        </div>
    </div>

    <?php /* Kesehatan Sistem (Gentelella "system health") — khusus admin: berisi info server */ ?>
    <?php if ($isAdmin): ?>
    <div class="panel card col-4" data-card="kesehatan" id="kesehatan">
        <h2>Kesehatan Sistem</h2>
        <div class="health-top">
            <div class="health-gauge"><?= svg_gauge((float)$health['disk_used'], (int)$health['count']['bad'] > 0 ? 'ch-c5' : ((int)$health['count']['warn'] > 0 ? 'ch-c4' : 'ch-c2'), 'Ruang disk terpakai ' . (int)$health['disk_used'] . '%') ?></div>
            <div class="health-counts">
                <span class="hc"><b style="color:var(--green)"><?= (int)$health['count']['ok'] ?></b><span>sehat</span></span>
                <span class="hc"><b style="color:var(--gold)"><?= (int)$health['count']['warn'] ?></b><span>peringatan</span></span>
                <span class="hc"><b style="color:#e0453a"><?= (int)$health['count']['bad'] ?></b><span>perlu diperbaiki</span></span>
            </div>
        </div>
        <div class="health-list">
            <?php foreach ($health['checks'] as $c): if ($c['status'] === 'info') { continue; } ?>
            <div class="hl<?= $c['status'] === 'bad' ? ' bad-l' : '' ?>">
                <span class="hl-dot <?= e($c['status']) ?>" title="<?= e($c['status']) ?>"></span>
                <span class="hl-name"><?= e($c['label']) ?></span>
                <span class="hl-val"><?= e($c['value']) ?></span>
                <?php if ($c['hint'] !== ''): ?><span class="hl-hint"><?= e($c['hint']) ?><?php if ($c['href'] !== ''): ?> · <a href="<?= e($c['href']) ?>">buka</a><?php endif; ?></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
        $info = array_values(array_filter($health['checks'], fn($c) => $c['status'] === 'info')); ?>
        <?php if ($info): ?><details style="margin-top:6px"><summary class="muted small" style="cursor:pointer">Informasi (<?= count($info) ?>)</summary>
            <?php foreach ($info as $c): ?><div class="hl"><span class="hl-dot info"></span><span class="hl-name"><?= e($c['label']) ?></span><span class="hl-val"><?= e($c['value']) ?></span></div><?php endforeach; ?>
        </details><?php endif; ?>
        <p class="muted small" style="margin:10px 0 0">Pemeriksaan baca-saja tiap memuat dasbor. Untuk diagnosa menyeluruh dari terminal: <code>php cek-kompresa.php</code>.</p>
    </div>
    <?php endif; /* isAdmin */ ?>
</div>

<div class="g12">
    <div class="panel card col-4" data-card="gudang">
        <div class="panel-head"><h2>Stok Gudang</h2><div class="panel-actions"><a class="btn btn-ghost btn-sm" href="<?= u('/admin/gudang/transfer') ?>">Transfer →</a></div></div>
        <?php if ($whSummary): ?>
        <table class="a-table">
            <thead><tr><th><?= e(t('branch_name')) ?></th><th>Kode</th><th>SKU aktif</th><th>Total unit</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($whSummary as $ws): ?>
            <tr>
                <td><?= e($ws['name']) ?></td>
                <td><strong><?= e($ws['code']) ?></strong></td>
                <td><?= (int)$ws['n_sku'] ?></td>
                <td><strong><?= (int)$ws['total_qty'] ?></strong></td>
                <td><span class="pill <?= (int)$ws['active'] ? 'ok' : 'off' ?>"><?= (int)$ws['active'] ? 'aktif' : 'nonaktif' ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="muted small">Total lintas gudang: <strong><?= $nf(array_sum(array_map(fn($ws) => (int)$ws['total_qty'], $whSummary))) ?> unit</strong> — diperbarui otomatis setiap mutasi stok.</p>
        <?php else: ?>
        <p class="muted">Belum ada data gudang — buka modul Gudang untuk menambah lokasi.</p>
        <?php endif; ?>
    </div>

    <div class="panel card col-4 <?= $whLow ? 'attention' : '' ?>" data-card="stok">
        <div class="panel-head"><h2>Stok Menipis</h2><?php if ($isAdmin): ?><div class="panel-actions"><a class="btn btn-ghost btn-sm" href="<?= u('/admin/gudang/transfer') ?>">Restock →</a></div><?php endif; ?></div>
        <?php if ($whLow): ?>
        <div class="a-scroll"><table class="a-table">
            <thead><tr><th>Produk</th><th>SKU</th><th>Unit</th></tr></thead>
            <tbody>
            <?php foreach ($whLow as $wl): ?>
            <tr>
                <td><a href="<?= u('/admin/produk/edit/' . (int)$wl['id']) ?>" title="<?= e((string)$wl['name_id']) ?>"><?= e(excerpt_of((string)$wl['name_id'], 26)) ?></a></td>
                <td><small><?= e((string)$wl['sku']) ?></small></td>
                <td><strong style="color:<?= (int)$wl['total_qty'] === 0 ? '#ef7c7c' : '#f5b96b' ?>"><?= (int)$wl['total_qty'] ?></strong></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <p class="muted small">Produk terbit dengan total stok gudang ≤ 5 unit — saatnya transfer/restock atau ubah status ketersediaan.</p>
        <?php else: ?>
        <p class="muted">Semua produk terbit masih punya stok aman. 👍</p>
        <?php endif; ?>
    </div>

    <div class="panel card col-4" data-card="aksi">
        <h2>Aksi Cepat</h2>
        <div class="quick-actions">
            <a class="btn btn-glow" href="<?= u('/admin/produk/baru') ?>">+ <?= e(t('a_products')) ?></a>
            <?php if ($isAdmin): ?>
            <a class="btn btn-outline" href="<?= u('/admin/artikel/baru') ?>">+ <?= e(t('a_articles')) ?></a>
            <a class="btn btn-outline" href="<?= u('/admin/halaman/baru') ?>">+ <?= e(t('a_pages')) ?></a>
            <a class="btn btn-outline" href="<?= u('/admin/bundling/baru') ?>">+ 🎁 Paket Bundling</a>
            <a class="btn btn-outline" href="<?= u('/admin/pengaturan') ?>">⚙️ <?= e(t('a_settings')) ?></a>
            <a class="btn btn-outline" href="<?= u('/admin/backup') ?>">💾 <?= e(t('a_backup')) ?></a>
            <?php endif; ?>
            <a class="btn btn-outline" href="<?= u('/admin/media') ?>">🖼️ <?= e(t('a_media')) ?></a>
        </div>
    </div>
</div>
