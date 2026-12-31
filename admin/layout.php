<?php
/** Admin layout — kerangka konsol admin v1.24.0 «KASUARI EMAS».
 *  Pola AdminLTE 4 (treeview, sidebar-mini, breadcrumb, navbar dropdown,
 *  control-sidebar, color-mode) + Gentelella v4 (rail, ⌘K, aksesibilitas).
 *  Tanpa JS: menu tampil semua terbuka, semua tautan tetap jalan. */
$fl     = aflash();
$ar     = $GLOBALS['__aroute'] ?? '/';
$isAdmin = ($GLOBALS['__admin_role'] ?? 'admin') === 'admin';
$meName = (string)($_SESSION['admin_name'] ?? 'Admin');

/* Peta navigasi berkelompok: [label grup, ikon, [[path, ikon, label], …]] */
$navGroups = [
    ['Katalog', 'layers', [
        ['/produk', 'box', t('a_products')],
        ['/kategori', 'folder', t('a_categories')],
        ['/merek', 'tag', t('a_brands')],
        ['/bundling', 'gift', 'Bundling'],
    ]],
    ['Konten', 'file', [
        ['/artikel', 'doc', t('a_articles')],
        ['/halaman', 'clipboard', t('a_pages')],
        ['/banner', 'image', 'Banner'],
        ['/faq', 'help', t('a_faqs')],
        ['/testimoni', 'star', t('a_testimonials')],
    ]],
    ['Bisnis', 'wallet', [
        ['/penjualan', 'wallet', 'Penjualan'],
        ['/pelanggan', 'users', 'Reseller'],
        ['/pesan', 'inbox', t('a_messages')],
    ]],
    ['Inventaris', 'building', [
        ['/gudang', 'building', t('a_branches')],
    ]],
    ['Data', 'chart', [
        ['/analitik', 'chart', 'Analitik'],
        ['/pengunjung', 'users', 'Pengunjung'],
        ['/heat', 'heatmap', 'Heatmap'],
    ]],
    ['Sistem', 'cog', [
        ['/seo', 'seo', 'SEO Center'],
        ['/audit', 'clipboard', 'Log Aktivitas'],
        ['/logs', 'alert', 'Log Error'],
        ['/media', 'image', t('a_media')],
        ['/users', 'user', t('a_users')],
        ['/redirect', 'link', t('a_redirects')],
        ['/pengaturan', 'cog', t('a_settings')],
        ['/backup', 'database', t('a_backup')],
    ]]];
/* Editor (info & cs) hanya melihat: Dashboard, Produk, Media — grup kosong dibuang */
if (!$isAdmin) {
    $allow = ['/', '/produk', '/media'];
    $navGroups = array_values(array_map(fn($g) => [$g[0], $g[1], array_values(array_filter($g[2], fn($it) => in_array($it[0], $allow, true)))], $navGroups));
    $navGroups = array_values(array_filter($navGroups, fn($g) => $g[2]));
}
$navActive = function (string $path) use ($ar): bool {
    return $path === '/' ? $ar === '/' : str_starts_with($ar, $path);
};
/* Item aktif (untuk breadcrumb + judul halaman) + label sub-halaman */
$crumb = $ar === '/' || $ar === '' ? [t('a_dashboard'), t('a_dashboard'), '/'] : null;
foreach ($navGroups as $g) {
    foreach ($g[2] as $it) {
        if ($navActive($it[0])) {
            $crumb = [$g[0], $it[2], $it[0]];
            break 2;
        }
    }
}
$subLbl = '';
if ($crumb !== null) {
    $rest = substr($ar, strlen($crumb[2]));
    $rest = '/' . ltrim($rest, '/');
    $subs = ['baru' => 'Baru', 'edit' => 'Edit', 'import' => 'Import', 'export' => 'Ekspor', 'kanban' => 'Papan Kanban',
        'transfer' => 'Transfer stok', 'mutasi' => 'Mutasi stok', 'qr-label' => 'Label QR', 'pilih' => 'Pilih media'];
    $seg = trim($rest, '/');
    [$s1, $s2] = array_pad(explode('/', $seg), 2, '');
    if ($seg !== '') {
        $subLbl = $subs[$s1] ?? ucfirst($s1);
        if ($s2 !== '' && ctype_digit($s2)) {
            $subLbl .= ' #' . $s2;
        } elseif ($subs[$s2] ?? null) {
            $subLbl = $subs[$s2];
        }
    }
}
$pageTitle = $crumb[1] ?? 'Admin';

$unread = 0;
try {
    $unread = (int)db()->query('SELECT COUNT(*) n FROM contact_messages WHERE is_read = 0')->fetch()['n'];
} catch (Throwable) {
}
$notifs = aw_notifications();
$meMail = '';
try {
    $st = db()->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
    $st->execute([(int)($_SESSION['admin_id'] ?? 0)]);
    $meMail = (string)($st->fetch()['email'] ?? '');
} catch (Throwable) {
}
$dbLbl = db_driver() === 'mysql' ? 'MySQL terhubung' : 'SQLite mode';

/* Aksi cepat palet perintah — hanya yang boleh diakses peran ini */
$actions = [['+ ' . t('a_products'), u('/admin/produk/baru'), 'plus']];
if ($isAdmin) {
    $actions = array_merge($actions, [
        ['+ ' . t('a_articles'), u('/admin/artikel/baru'), 'plus'],
        ['+ ' . t('a_pages'), u('/admin/halaman/baru'), 'plus'],
        ['+ Paket bundling', u('/admin/bundling/baru'), 'plus'],
        ['+ Dokumen penjualan', u('/admin/penjualan/baru'), 'plus'],
        ['Papan Kanban penjualan', u('/admin/penjualan/kanban'), 'kanban'],
        ['Log aktivitas (audit)', u('/admin/audit'), 'clipboard'],
        ['Kesehatan sistem', u('/admin') . '#kesehatan', 'activity'],
        ['Backup database', u('/admin/backup'), 'database'],
        ['Pengaturan situs', u('/admin/pengaturan'), 'cog'],
    ]);
}
$actions[] = ['Lihat situs (tab baru)', u('/'), 'globe'];

/* Data untuk assets/js/admin.js */
$kaData = [
    'csrf'      => csrf_token(),
    'nav'       => [],
    'actions'   => array_map(fn($a) => ['l' => $a[0], 'h' => $a[1], 'i' => a_icon($a[2])], $actions),
    'urlSearch' => u('/admin/cari-produk'),
    'urlEdit'   => u('/admin/produk/edit/'),
    'urlTodo'   => u('/admin/todo'),
];
foreach ($navGroups as $g) {
    foreach ($g[2] as $it) {
        $kaData['nav'][] = ['l' => $it[2], 'h' => u('/admin' . $it[0]), 'g' => $g[0], 'i' => a_icon($it[1])];
    }
}
$kaData['nav'][] = ['l' => t('a_dashboard'), 'h' => u('/admin'), 'g' => 'Utama', 'i' => a_icon('grid')];
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($pageTitle) ?> — Admin <?= e(setting('site_name')) ?></title>
<link rel="icon" type="image/png" href="/assets/img/brand/favicon-64.png">
<script>
/* Diterapkan SEBELUM CSS dimuat (anti kedipan): penanda JS, tema Light/Dark/Auto
   (pola color-mode AdminLTE 4), warna aksen, dan tata letak dari localStorage.
   Default tetap CERAH (ketentuan v1.14.0). */
(function () {
    var d = document.documentElement;
    var get = function (k, v) { try { var x = localStorage.getItem(k); return (x === null || x === undefined) ? v : x; } catch (e) { return v; } };
    d.classList.add('js');
    var t = get('kompresaTheme', 'light');
    if (t !== 'light' && t !== 'dark' && t !== 'auto') { t = 'light'; }
    var dark = t === 'dark' || (t === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
    d.dataset.theme = dark ? 'dark' : 'light';
    d.setAttribute('data-theme-mode', t);
    var a = get('kompresaAccent', '');
    if (a && /^[a-z]{3,12}$/.test(a) && a !== 'ungu') { d.setAttribute('data-accent', a); }
    if (get('kompresaPref_rail', '0') === '1') { d.classList.add('rail'); }
    if (get('kompresaPref_boxed', '0') === '1') { d.classList.add('boxed'); }
    if (get('kompresaPref_fixedfoot', '0') === '1') { d.classList.add('fixed-foot'); }
    if (get('kompresaPref_compact', '0') === '1') { d.classList.add('compact'); }
})();
</script>
<link rel="stylesheet" href="/assets/css/admin.css?v=<?= KOMPRESA_ASSET_VER ?>">
</head>
<body class="admin-body">
<a class="skip-link" href="#a-content">Lewati ke konten</a>
<div class="aurora" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>

<?php /* Staging environment (Roadmap #72) — penanda jelas agar konten staging tak tertukar */ ?>
<?php if (KOMPRESA_APP_ENV === 'staging'): ?>
<div style="background:#7a1f1f;color:#fff;text-align:center;padding:8px 14px;font-weight:800;letter-spacing:.04em">
    🧪 STAGING — <?= e(KOMPRESA_VERSION) ?> · seluruh halaman noindex · JANGAN isi data produksi di sini
</div>
<?php endif; ?>

<div class="admin-shell">
    <aside class="a-sidebar" id="aSidebar" aria-label="Menu utama">
        <div class="a-brand">
            <img src="/assets/img/brand/logo.png" alt="" width="36" height="36">
            <div><strong>KOMPRES<b>A</b></strong><small>CMS <?= e(KOMPRESA_VERSION) ?></small></div>
        </div>
        <nav class="a-nav">
            <a href="<?= u('/admin') ?>" class="nav-link<?= $navActive('/') ? ' active' : '' ?>"><span class="ico"><?= a_icon('grid') ?></span><span class="nav-label"><?= e(t('a_dashboard')) ?></span></a>
            <?php foreach ($navGroups as $g): [$gLbl, $gIco, $items] = $g;
                $gOpen = false;
                foreach ($items as $it) { if ($navActive($it[0])) { $gOpen = true; } } ?>
            <div class="nav-item<?= $gOpen ? ' open' : '' ?>">
                <button type="button" class="nav-link nav-toggle" aria-expanded="true">
                    <span class="ico"><?= a_icon($gIco) ?></span><span class="nav-label"><?= e($gLbl) ?></span><?= a_icon('chevron', 'ic nav-caret') ?>
                </button>
                <ul class="nav-treeview">
                    <?php foreach ($items as $it): [$path, $icon, $label] = $it; ?>
                    <li><a href="<?= u('/admin' . $path) ?>" class="nav-link<?= $navActive($path) ? ' active' : '' ?>">
                        <span class="ico"><?= a_icon($icon) ?></span><span class="nav-label"><?= e($label) ?></span>
                        <?php if ($path === '/pesan' && $unread > 0): ?><span class="a-badge" title="<?= $unread ?> belum dibaca"><?= $unread ?></span><?php endif; ?>
                    </a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </nav>
        <div class="a-side-foot">
            <a href="<?= u('/') ?>" target="_blank" rel="noopener"><?= a_icon('globe') ?> <span class="lbl"><?= e(t('a_view_site')) ?></span></a>
            <a href="<?= u('/admin/logout') ?>"><?= a_icon('logout') ?> <span class="lbl"><?= e(t('a_logout')) ?></span></a>
        </div>
    </aside>
    <div class="a-scrim" id="aScrim" hidden></div>

    <div class="a-main">
        <header class="a-topbar">
            <button class="a-burger" id="aBurger" aria-label="Menu">☰</button>
            <button class="top-btn a-rail-btn" id="aRailBtn" type="button" aria-label="Kecilkan menu jadi ikon saja" aria-pressed="false" title="Kecilkan menu jadi ikon saja"><?= a_icon('sidebar') ?></button>
            <nav class="a-crumb" aria-label="Jejak navigasi">
                <ol>
                    <li><a href="<?= u('/admin') ?>">Beranda</a></li>
                    <?php if ($crumb !== null): ?><li><?= e($crumb[0]) ?></li><li><?= e($crumb[1]) ?><?php if ($subLbl !== ''): ?> · <?= e($subLbl) ?><?php endif; ?></li><?php endif; ?>
                </ol>
                <h1><?= e($pageTitle) ?><?php if ($subLbl !== ''): ?> <small class="muted" style="font-weight:600;font-size:.8rem"><?= e($subLbl) ?></small><?php endif; ?></h1>
            </nav>
            <?php /* Pencari produk global (v1.16.0 BEO EMAS) — ketik nama/SKU di mana saja → jump-to-edit */ ?>
            <div class="q-top-wrap">
                <input id="qTop" class="q-top" type="search" autocomplete="off" spellcheck="false"
                       placeholder="⌕ Cari produk — nama / SKU…" aria-label="Cari produk">
                <div class="q-top-dd" id="qTopDD" hidden></div>
            </div>
            <div class="a-top-right">
                <button class="top-btn" id="aPalBtn" type="button" title="Palet perintah (Ctrl+K)" aria-label="Palet perintah"><?= a_icon('search') ?><span class="kbd">Ctrl K</span></button>
                <div class="dd">
                    <button class="top-btn" type="button" data-dd aria-controls="ddNotif" aria-expanded="false" title="Notifikasi" aria-label="Notifikasi">
                        <?= a_icon('bell') ?><?php if ($notifs): ?><span class="cnt"><?= count($notifs) ?></span><?php endif; ?>
                    </button>
                    <div class="dd-menu" id="ddNotif" hidden aria-label="Notifikasi">
                        <div class="dd-head"><span>Perlu perhatian</span><a class="btn btn-ghost btn-sm" href="<?= u('/admin') ?>">Dasbor</a></div>
                        <?php if (!$notifs): ?><div class="dd-empty">Semua beres — tidak ada yang perlu ditindaklanjuti. 👍</div><?php endif; ?>
                        <?php foreach ($notifs as $n): ?>
                        <a class="dd-item <?= e($n['cls']) ?>" href="<?= e($n['href']) ?>"><span class="nt-ico"><?= a_icon($n['ico']) ?></span>
                            <span class="nt-body"><?= $n['text'] /* HTML aman: dibangun di aw_notifications() dgn e() */ ?><small><?= e($n['when']) ?></small></span></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="theme-toggle top-btn" id="themeToggle" type="button" title="Ganti tema terang / gelap" aria-label="Ganti tema"><span id="themeIco">☀️</span></button>
                <button class="top-btn" id="aFullBtn" type="button" title="Layar penuh" aria-label="Layar penuh" aria-pressed="false"><?= a_icon('monitor') ?></button>
                <div class="dd">
                    <button class="top-btn" type="button" data-dd aria-controls="ddUser" aria-expanded="false" title="Akun" aria-label="Menu akun" style="padding:0 3px">
                        <span class="u-av"><?= e(mb_strtoupper(mb_substr($meName, 0, 1))) ?></span>
                    </button>
                    <div class="dd-menu dd-user" id="ddUser" hidden aria-label="Menu akun">
                        <div class="dd-item"><span class="u-av"><?= e(mb_strtoupper(mb_substr($meName, 0, 1))) ?></span>
                            <span class="nt-body"><b><?= e($meName) ?></b><small><?= e($meMail) ?> · peran: <?= $isAdmin ? 'Admin' : 'Editor' ?></small></span></div>
                        <div class="dd-sep"></div>
                        <?php if ($isAdmin): ?><a class="dd-item" href="<?= u('/admin/users') ?>"><?= a_icon('users') ?> <?= e(t('a_users')) ?></a><?php endif; ?>
                        <a class="dd-item" href="<?= u('/') ?>" target="_blank" rel="noopener"><?= a_icon('globe') ?> <?= e(t('a_view_site')) ?></a>
                        <div class="dd-sep"></div>
                        <a class="dd-item" href="<?= u('/admin/logout') ?>"><?= a_icon('logout') ?> <?= e(t('a_logout')) ?></a>
                    </div>
                </div>
                <button class="top-btn" id="aCtrlBtn" type="button" title="Preferensi, tugas & pintasan" aria-label="Panel preferensi" aria-controls="aCtrl" aria-expanded="false"><?= a_icon('sliders') ?></button>
            </div>
        </header>

        <main class="a-content" id="a-content">
            <?php if ($fl): ?>
            <div class="flash <?= $fl['ok'] ? 'flash-ok' : 'flash-err' ?>"><?= e($fl['msg']) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>

        <footer class="a-foot">
            <small>KOMPRESA CMS <?= e(KOMPRESA_VERSION . ' «' . KOMPRESA_CODENAME . '»') ?> — PHP <?= e(PHP_VERSION) ?> · <?= e($dbLbl) ?></small>
        </footer>
    </div>
</div>

<?php /* Panel kanan (AdminLTE control-sidebar): Preferensi · Tugas · Pintasan.
   Tanpa JS panel disembunyikan (tidak bisa dipakai) — JS melepas atribut hidden. */ ?>
<aside class="ctrl-sidebar" id="aCtrl" aria-label="Panel preferensi" aria-hidden="true" hidden>
    <div class="ctrl-tabs" role="tablist" aria-label="Panel preferensi">
        <button type="button" role="tab" data-pane="ctrl-pref" class="on" aria-selected="true"><?= a_icon('sliders') ?> Preferensi</button>
        <button type="button" role="tab" data-pane="ctrl-todo" aria-selected="false"><?= a_icon('check') ?> Tugas<?php if (todo_open_count() > 0): ?> <span class="a-badge"><?= todo_open_count() ?></span><?php endif; ?></button>
        <button type="button" role="tab" data-pane="ctrl-help" aria-selected="false"><?= a_icon('help') ?> Pintasan</button>
        <button type="button" class="ctrl-x" id="aCtrlClose" aria-label="Tutup panel" title="Tutup"><?= a_icon('x') ?></button>
    </div>
    <section class="ctrl-pane on" id="ctrl-pref" role="tabpanel" aria-label="Preferensi">
        <div class="ctrl-title">Tema tampilan</div>
        <div class="seg" data-seg="theme" role="group" aria-label="Tema tampilan">
            <button type="button" data-value="light" class="on" aria-pressed="true"><?= a_icon('sun') ?> Terang</button>
            <button type="button" data-value="dark" aria-pressed="false"><?= a_icon('moon') ?> Gelap</button>
            <button type="button" data-value="auto" aria-pressed="false">Otomatis</button>
        </div>
        <div class="ctrl-title">Warna aksen</div>
        <div class="sw-list" role="group" aria-label="Warna aksen">
            <?php foreach (['ungu' => 'Ungu (bawaan)', 'biru' => 'Biru', 'teal' => 'Teal', 'hijau' => 'Hijau', 'oranye' => 'Oranye', 'merah' => 'Merah', 'mawar' => 'Mawar', 'sian' => 'Sian'] as $k => $lbl): ?>
            <button type="button" class="sw<?= $k === 'ungu' ? ' on' : '' ?>" data-accent="<?= e($k) ?>" aria-label="<?= e($lbl) ?>" title="<?= e($lbl) ?>" aria-pressed="<?= $k === 'ungu' ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="ctrl-title">Tata letak</div>
        <div class="pref-row"><span>Menu ringkas (ikon saja)<small>lebar lagi saat kursor menyentuh menu — hanya di desktop</small></span>
            <button type="button" class="tgl" data-pref="rail" aria-pressed="false" aria-label="Nyalakan opsi ini" title="Nyala / mati"></button></div>
        <div class="pref-row"><span>Lebar terbatas (kotak)<small>isi halaman dibatasi 1240px, rapi di layar lebar</small></span>
            <button type="button" class="tgl" data-pref="boxed" aria-pressed="false" aria-label="Nyalakan opsi ini" title="Nyala / mati"></button></div>
        <div class="pref-row"><span>Footer tetap di bawah</span>
            <button type="button" class="tgl" data-pref="fixedfoot" aria-pressed="false" aria-label="Nyalakan opsi ini" title="Nyala / mati"></button></div>
        <div class="pref-row"><span>Mode padat<small>jarak &amp; ukuran tabel lebih ringkas</small></span>
            <button type="button" class="tgl" data-pref="compact" aria-pressed="false" aria-label="Nyalakan opsi ini" title="Nyala / mati"></button></div>
        <div class="ctrl-title">Panel dasbor</div>
        <div class="pref-row"><span id="aPrefRemoved"></span>
            <button type="button" class="btn btn-sm btn-outline" id="aPrefRestore" hidden>Pulihkan panel</button></div>
        <div class="ctrl-title">Lainnya</div>
        <div class="pref-row"><span>Atur ulang preferensi<small>tema, warna, tata letak &amp; panel kembali ke bawaan</small></span>
            <button type="button" class="btn btn-sm btn-ghost" id="aPrefReset">Atur ulang</button></div>
        <p class="muted small" style="margin-top:14px">Preferensi tersimpan di browser ini (localStorage) — tidak memengaruhi admin lain. Koneksi: <b><?= e($dbLbl) ?></b>.</p>
    </section>
    <section class="ctrl-pane" id="ctrl-todo" role="tabpanel" aria-label="Tugas">
        <div data-todo>
            <?php /* daftar awal dari server (dibaca admin.js untuk menyinkronkan semua kotak tugas) */ ?>
            <ul class="todo-list">
                <?php $kaTodos = todo_list(); if (!$kaTodos): ?><li class="todo-empty">Belum ada tugas — tulis di atas lalu Enter.</li><?php endif; ?>
                <?php foreach ($kaTodos as $t): ?>
                <li class="todo-item<?= $t['done'] ? ' done' : '' ?>" data-id="<?= (int)$t['id'] ?>"><input type="checkbox" aria-label="Tandai selesai"<?= $t['done'] ? ' checked' : '' ?>><span class="todo-text"><?= e($t['text']) ?></span><button type="button" class="todo-del" aria-label="Hapus tugas">×</button></li>
                <?php endforeach; ?>
            </ul>
            <div class="todo-foot"><span><b class="todo-open-n"><?= todo_open_count() ?></b> terbuka</span><button type="button" class="btn btn-ghost btn-sm" data-todo-clear>Bersihkan selesai</button></div>
        </div>
    </section>
    <section class="ctrl-pane" id="ctrl-help" role="tabpanel" aria-label="Pintasan keyboard">
        <div class="ctrl-title">Pintasan keyboard</div>
        <ul class="sh-list">
            <li><span>Buka palet perintah (menu, aksi, produk)</span><span><span class="kbd">Ctrl</span><span class="kbd">K</span></span></li>
            <li><span>Fokus pencari produk</span><span class="kbd">/</span></li>
            <li><span>Tutup panel / menu / palet</span><span class="kbd">Esc</span></li>
            <li><span>Pilih hasil palet</span><span><span class="kbd">↑</span><span class="kbd">↓</span><span class="kbd">Enter</span></span></li>
        </ul>
        <div class="ctrl-title">Tip</div>
        <ul class="muted small" style="margin-left:18px;line-height:1.7">
            <li>Tombol <b>−</b> pada panel dasbor melipat panel; <b>⤢</b> memperbesar; <b>×</b> menyembunyikan (pulihkan di Preferensi).</li>
            <li>Menu grup (Katalog, Konten, …) bisa dibuka-tutup; klik ikon <b>↤</b> untuk mode ikon saja.</li>
            <li>Kotak <b>cari menu</b> di sidebar menyaring menu saat mengetik.</li>
            <li>Seret kartu di <b>Papan Kanban</b> penjualan untuk mengubah status dokumen.</li>
        </ul>
        <div class="ctrl-title">Bantuan</div>
        <p class="muted small">Panduan lengkap: <code>docs/TUTORIAL-LENGKAP.md</code> · operasional: <code>docs/PANDUAN-OPS.md</code> · riwayat rilis: <code>CHANGELOG.md</code>.</p>
    </section>
</aside>

<script type="application/json" id="kaData"><?= json_encode($kaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script>
/* Pencari produk global (v1.16.0) — debounce fetch JSON, pilih → edit.
   Navigasi keyboard: ↑ ↓ pilih, Enter buka, Esc tutup. (Burger & tema kini di assets/js/admin.js.) */
(function () {
    var box = document.getElementById('qTop');
    var dd = document.getElementById('qTopDD');
    if (!box || !dd) { return; }
    var urlApi = <?= json_encode(u('/admin/cari-produk')) ?>;
    var urlEdit = <?= json_encode(u('/admin/produk/edit/')) ?>;
    var urlLihat = <?= json_encode(u('/produk/')) ?>;
    var tCari = null, hasilCari = [], pilihCari = -1;

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function statusPill(st) {
        var cls = st === 'live' ? 'ok' : (st === 'draft' ? 'err' : 'warn');
        var lbl = st === 'live' ? 'Live' : (st === 'draft' ? 'Draft' : 'Terjadwal');
        return '<span class="pill ' + cls + '">' + lbl + '</span>';
    }
    function renderCari() {
        if (!hasilCari.length) {
            dd.innerHTML = '<div class="q-empty">Tidak ada produk yang cocok.</div>';
        } else {
            dd.innerHTML = hasilCari.map(function (r, i) {
                var img = r.img ? '<img src="' + esc(r.img) + '" alt="" loading="lazy">' : '<span class="q-noimg">▦</span>';
                return '<a class="q-item' + (i === pilihCari ? ' on' : '') + '" data-id="' + r.id + '" href="' + urlEdit + r.id + '">' +
                    img + '<span class="q-meta"><b>' + esc(r.name) + '</b>' +
                    '<small>' + (r.sku ? esc(r.sku) + ' · ' : '') + '/produk/' + esc(r.slug) + '</small></span>' +
                    statusPill(r.status) + '</a>';
            }).join('');
        }
        dd.hidden = false;
    }
    function tutupCari() { dd.hidden = true; pilihCari = -1; }
    function cari() {
        var q = box.value.trim();
        if (q.length < 2) { tutupCari(); return; }
        fetch(urlApi + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (arr) {
                hasilCari = Array.isArray(arr) ? arr : [];
                pilihCari = -1;
                renderCari();
            })
            .catch(function () { tutupCari(); });
    }
    box.addEventListener('input', function () {
        if (tCari) { clearTimeout(tCari); }
        tCari = setTimeout(cari, 300);
    });
    box.addEventListener('focus', function () { if (box.value.trim().length >= 2) { cari(); } });
    box.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') { tutupCari(); box.blur(); return; }
        if (dd.hidden || !hasilCari.length) { return; }
        if (ev.key === 'ArrowDown') { ev.preventDefault(); pilihCari = Math.min(pilihCari + 1, hasilCari.length - 1); renderCari(); }
        else if (ev.key === 'ArrowUp') { ev.preventDefault(); pilihCari = Math.max(pilihCari - 1, 0); renderCari(); }
        else if (ev.key === 'Enter') {
            ev.preventDefault();
            var it = hasilCari[Math.max(0, pilihCari)];
            if (it) { window.location.href = urlEdit + it.id; }
        } else if (ev.key === 'Tab' && hasilCari.length && pilihCari >= 0) {
            window.location.href = urlEdit + hasilCari[pilihCari].id;
        }
    });
    dd.addEventListener('click', function (ev) {
        var a = ev.target.closest('.q-item');
        if (a) { tutupCari(); }
        else if (ev.target.closest('.q-open-site')) {
            ev.preventDefault();
            var it2 = hasilCari[pilihCari >= 0 ? pilihCari : 0];
            if (it2) { window.open(urlLihat + it2.slug, '_blank'); }
        }
    });
    document.addEventListener('click', function (ev) {
        if (!ev.target.closest('.q-top-wrap')) { tutupCari(); }
    });
})();
document.querySelectorAll('.a-confirm').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
        if (!confirm(<?= json_encode(t('a_confirm_delete')) ?>)) ev.preventDefault();
    });
});
</script>
<script src="/assets/js/admin.js?v=<?= KOMPRESA_ASSET_VER ?>"></script>
<?php if (preg_match('~^/(produk|artikel|halaman)/(baru|edit)~', $ar)): ?>
<script src="/assets/js/seo-analyzer.js?v=<?= KOMPRESA_ASSET_VER ?>"></script>
<?php endif; ?>
<?php /* Tag chips satu-per-satu + slug ⚡ + guard form (v1.9.9) — semua form entitas */ ?>
<?php if (preg_match('~^/(produk|artikel|halaman|kategori|merek)/(baru|edit)~', $ar)): ?>
<script src="/assets/js/tag-chips.js?v=<?= KOMPRESA_ASSET_VER ?>"></script>
<?php endif; ?>
</body>
</html>
