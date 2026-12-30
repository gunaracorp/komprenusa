<?php
/** Admin layout — sidebar futuristik + konten */
$fl    = aflash();
$ar    = $GLOBALS['__aroute'] ?? '/';
$navItems = [
    ['/', '📊', t('a_dashboard')],
    ['/produk', '📦', t('a_products')],
    ['/bundling', '🎁', 'Bundling'],
    ['/kategori', '🗂️', t('a_categories')],
    ['/merek', '🏷️', t('a_brands')],
    ['/artikel', '📰', t('a_articles')],
    ['/halaman', '📄', t('a_pages')],
    ['/faq', '❓', t('a_faqs')],
    ['/testimoni', '⭐', t('a_testimonials')],
    ['/pesan', '✉️', t('a_messages')],
    ['/banner', '📢', 'Banner'],
    ['/penjualan', '💰', 'Penjualan'],
    ['/pelanggan', '🤝', 'Reseller'],
    ['/gudang', '🏬', t('a_branches')],
    ['/analitik', '📈', 'Analitik'],
    ['/heat', '🔥', 'Heatmap'],
    ['/seo', '🚀', 'SEO Center'],
    ['/audit', '🧭', 'Log Aktivitas'],
    ['/logs', '🧾', 'Log Error'],
    ['/media', '🖼️', t('a_media')],
    ['/users', '👥', t('a_users')],
    ['/redirect', '↪️', t('a_redirects')],
    ['/pengaturan', '⚙️', t('a_settings')],
    ['/backup', '💾', t('a_backup')],
];
/* Editor (info & cs) hanya melihat: Dashboard, Produk, Media */
if (($GLOBALS['__admin_role'] ?? 'admin') !== 'admin') {
    $navItems = array_values(array_filter($navItems, fn($it) => in_array($it[0], ['/', '/produk', '/media'], true)));
}
$unread = 0;
try {
    $unread = (int)db()->query('SELECT COUNT(*) n FROM contact_messages WHERE is_read = 0')->fetch()['n'];
} catch (Throwable) {
}
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Admin — <?= e(setting('site_name')) ?></title>
<link rel="icon" type="image/png" href="/assets/img/brand/favicon-64.png">
<script>
/* Tema diterapkan SEBELUM CSS dimuat (anti kedipan) — default: CERAH (v5.0.0). */
try { document.documentElement.dataset.theme = localStorage.getItem('kompresaTheme') || 'light'; }
catch (e) { document.documentElement.dataset.theme = 'light'; }
</script>
<link rel="stylesheet" href="/assets/css/admin.css?v=<?= KOMPRESA_ASSET_VER ?>">
</head>
<body class="admin-body">
<div class="aurora" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>

<?php /* Staging environment (Roadmap #72) — penanda jelas agar konten staging tak tertukar */ ?>
<?php if (KOMPRESA_APP_ENV === 'staging'): ?>
<div style="background:#7a1f1f;color:#fff;text-align:center;padding:8px 14px;font-weight:800;letter-spacing:.04em">
    🧪 STAGING — <?= e(KOMPRESA_VERSION) ?> · seluruh halaman noindex · JANGAN isi data produksi di sini
</div>
<?php endif; ?>

<div class="admin-shell">
    <aside class="a-sidebar" id="aSidebar">
        <div class="a-brand">
            <img src="/assets/img/brand/logo.png" alt="" width="36" height="36">
            <div><strong>KOMPRES<b>A</b></strong><small>CMS <?= e(KOMPRESA_VERSION) ?></small></div>
        </div>
        <nav class="a-nav">
            <?php foreach ($navItems as $item): [$path, $icon, $label] = $item;
                $active = $path === '/' ? $ar === '/' : str_starts_with($ar, $path); ?>
            <a href="<?= u('/admin' . $path) ?>" class="<?= $active ? 'active' : '' ?>">
                <span class="ico"><?= $icon ?></span><?= e($label) ?>
                <?php if ($path === '/pesan' && $unread > 0): ?><span class="a-badge"><?= $unread ?></span><?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="a-side-foot">
            <a href="<?= u('/') ?>" target="_blank">🌐 <?= e(t('a_view_site')) ?></a>
            <a href="<?= u('/admin/logout') ?>">🚪 <?= e(t('a_logout')) ?></a>
        </div>
    </aside>

    <div class="a-main">
        <header class="a-topbar">
            <button class="a-burger" id="aBurger" aria-label="Menu">☰</button>
            <h1><?= e(t('a_welcome')) ?>, <?= e($_SESSION['admin_name'] ?? 'Admin') ?> 👋</h1>
            <div class="a-top-right">
                <button class="theme-toggle" id="themeToggle" type="button"
                        title="Ganti tema terang / gelap" aria-label="Ganti tema">
                    <span id="themeIco">☀️</span>
                </button>
                <span class="a-dot ok"></span> MySQL <?= e(db_driver() === 'mysql' ? 'connected' : 'SQLite mode') ?>
            </div>
        </header>

        <main class="a-content">
            <?php if ($fl): ?>
            <div class="flash <?= $fl['ok'] ? 'flash-ok' : 'flash-err' ?>"><?= e($fl['msg']) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>

        <footer class="a-foot">
            <small>KOMPRESA CMS <?= e(KOMPRESA_VERSION . ' «' . KOMPRESA_CODENAME . '»') ?> — PHP <?= e(PHP_VERSION) ?></small>
        </footer>
    </div>
</div>

<script>
document.getElementById('aBurger').addEventListener('click', function () {
    document.getElementById('aSidebar').classList.toggle('open');
});
/* Toggle tema terang/gelap (v5.0.0 GARUDA EMAS) — preferensi diingat di localStorage */
(function () {
    var tg = document.getElementById('themeToggle');
    var ico = document.getElementById('themeIco');
    if (!tg) { return; }
    function paint() {
        var dark = document.documentElement.dataset.theme === 'dark';
        if (ico) { ico.textContent = dark ? '🌙' : '☀️'; }
        tg.title = dark ? 'Ganti ke tema terang' : 'Ganti ke tema gelap';
    }
    paint();
    tg.addEventListener('click', function () {
        var cur = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = cur;
        try { localStorage.setItem('kompresaTheme', cur); } catch (e) { /* private mode */ }
        paint();
    });
})();
document.querySelectorAll('.a-confirm').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
        if (!confirm(<?= json_encode(t('a_confirm_delete')) ?>)) ev.preventDefault();
    });
});
</script>
<?php if (preg_match('~^/(produk|artikel|halaman)/(baru|edit)~', $ar)): ?>
<script src="/assets/js/seo-analyzer.js?v=<?= KOMPRESA_ASSET_VER ?>"></script>
<?php endif; ?>
<?php /* Tag chips satu-per-satu + slug ⚡ + guard form (v1.9.9) — semua form entitas */ ?>
<?php if (preg_match('~^/(produk|artikel|halaman|kategori|merek)/(baru|edit)~', $ar)): ?>
<script src="/assets/js/tag-chips.js?v=<?= KOMPRESA_ASSET_VER ?>"></script>
<?php endif; ?>
</body>
</html>
