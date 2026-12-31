<?php
/** Indeks kategori / merek (v1.24.1) — halaman "hub" untuk tautan menu Produk
 *  "Kategori" & "Merek" yang sebelumnya 404 (hanya /kategori/<slug> dan
 *  /merek/<slug> yang punya rute). Memakai ulang kartu kategori/merek beranda.
 * Variabel: $kind ('kategori'|'merek'), $items */
$isCat = $kind === 'kategori';
$title = $isCat ? t('nav_categories') : t('nav_brands');
$desc  = $isCat ? t('hub_categories_desc') : t('hub_brands_desc');
$base  = $isCat ? '/kategori/' : '/merek/';
?>
<section class="section page-head">
    <div class="wrap">
        <nav class="crumbs"><a href="<?= u('/') ?>"><?= e(t('home')) ?></a> › <a href="<?= u('/produk') ?>"><?= e(t('nav_products')) ?></a> › <span><?= e($title) ?></span></nav>
        <h1 class="page-title reveal"><?= icon_svg($isCat ? 'folder' : 'tag') ?> <?= e($title) ?></h1>
        <p class="page-sub reveal"><?= e($desc) ?></p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <?php if (!$items): ?>
        <p class="muted"><a href="<?= u('/produk') ?>"><?= e(t('hub_empty')) ?></a></p>
        <?php elseif ($isCat): ?>
        <div class="cat-grid">
            <?php foreach ($items as $c): ?>
            <a class="cat-card reveal tilt" href="<?= u($base . $c['slug']) ?>">
                <span class="cat-icon"><?= category_icon($c['slug'] ?? '') ?></span>
                <h3><?= e(tf($c, 'name')) ?></h3>
                <p><?= e(excerpt_of(tf($c, 'desc'), 80)) ?></p>
                <span class="cat-count"><?= (int)$c['product_count'] ?> <?= e(t('nav_products')) ?> →</span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="logo-grid">
            <?php foreach ($items as $b): ?>
            <a class="logo-card reveal tilt" href="<?= u($base . $b['slug']) ?>" title="<?= e($b['name']) ?>">
                <img src="<?= e(image_url($b['logo'])) ?>" alt="Logo <?= e($b['name']) ?>" loading="lazy" decoding="async" width="120" height="60">
                <span class="logo-name"><?= e($b['name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
