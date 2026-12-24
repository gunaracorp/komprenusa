<?php
/**
 * Header storefront — v1.9.2 «UNGU BIRU»
 * Satu baris bersih: logo · nav (tanpa wrap) · pencarian · keranjang · favorit ·
 * bahasa (singkat) · WA · burger. Toggle siang/malam DIHAPUS — tema tunggal terang.
 * Ikon memakai SVG inline (icon_svg) — anti "??" di semua perangkat.
 */
$pathNow = $GLOBALS['__route_path'] ?? '/';
$langShort = ['id' => 'ID', 'en' => 'EN', 'zh' => '中文'];
?>
<header class="site-header" id="siteHeader">
    <div class="wrap header-inner">
        <a href="<?= u('/') ?>" class="brand" aria-label="KOMPRESA">
            <img src="/assets/img/brand/logo.png" alt="Logo KOMPRESA" width="44" height="44" class="brand-logo">
            <span class="brand-text">
                <strong>KOMPRES<b>A</b></strong>
                <small><?= e(t('hero_title_1')) ?></small>
            </span>
        </a>

        <nav class="main-nav" aria-label="Main">
            <a href="<?= u('/') ?>" class="<?= active_nav('/') ? 'active' : '' ?>"><?= e(t('nav_home')) ?></a>
            <a href="<?= u('/produk') ?>" class="<?= active_nav('/produk') ? 'active' : '' ?>"><?= e(t('nav_products')) ?></a>
            <a href="<?= u('/artikel') ?>" class="<?= active_nav('/artikel') ? 'active' : '' ?>"><?= e(t('nav_articles')) ?></a>
            <?php foreach ($navPages as $np): ?>
            <a href="<?= u('/halaman/' . $np['slug']) ?>"><?= e(tf($np, 'title')) ?></a>
            <?php endforeach; ?>
            <a href="<?= u('/kontak') ?>" class="<?= active_nav('/kontak') ? 'active' : '' ?>"><?= e(t('nav_contact')) ?></a>
        </nav>

        <div class="header-actions">
            <form class="d-search" action="<?= u('/produk') ?>" method="get" role="search" autocomplete="off">
                <?= icon_svg('search', 'ic search-ic') ?>
                <input type="search" name="q" id="dq" placeholder="<?= e(t('nav_search')) ?>" aria-label="<?= e(t('nav_search')) ?>">
                <div class="suggest" id="suggest" hidden></div>
            </form>
            <a class="header-cart" href="<?= u('/keranjang') ?>" aria-label="<?= e(t('cart_title')) ?>"><?= icon_svg('cart') ?><span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
            <a class="header-fav" href="<?= u('/favorit') ?>" aria-label="<?= e(t('fav_label')) ?>"><?= icon_svg('heart') ?><span class="fav-badge" style="display:none">0</span></a>
            <div class="lang-switch" role="group" aria-label="Language">
                <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>" hreflang="<?= $lg ?>" title="<?= e(t('lang_' . $lg)) ?>"><?= e($langShort[$lg]) ?></a>
                <?php endforeach; ?>
            </div>
            <a class="btn btn-glow btn-sm header-wa" target="_blank" rel="noopener"
               href="<?= e(wa_link(setting('wa_number'), t('hero_sub'), true)) ?>">WA</a>
            <button class="burger" id="burger" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <div class="mobile-nav" id="mobileNav">
        <form class="m-search" action="<?= u('/produk') ?>" method="get" role="search">
            <input type="search" name="q" placeholder="<?= e(t('nav_search')) ?>" aria-label="<?= e(t('nav_search')) ?>">
            <button type="submit" aria-label="<?= e(t('nav_search')) ?>"><?= icon_svg('search') ?></button>
        </form>
        <a href="<?= u('/') ?>"><?= e(t('nav_home')) ?></a>
        <a href="<?= u('/produk') ?>"><?= e(t('nav_products')) ?></a>
        <a href="<?= u('/artikel') ?>"><?= e(t('nav_articles')) ?></a>
        <?php foreach ($navPages as $np): ?>
        <a href="<?= u('/halaman/' . $np['slug']) ?>"><?= e(tf($np, 'title')) ?></a>
        <?php endforeach; ?>
        <a href="<?= u('/kontak') ?>"><?= e(t('nav_contact')) ?></a>
        <a href="<?= u('/keranjang') ?>"><?= icon_svg('cart') ?> <?= e(t('cart_title')) ?></a>
        <div class="lang-switch m-lang">
            <?php foreach (['id', 'en', 'zh'] as $lg): ?>
            <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"><?= e($langShort[$lg]) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
