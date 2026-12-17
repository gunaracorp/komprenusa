<?php
/** Header storefront — glass nav + language switcher + search */
$pathNow = $GLOBALS['__route_path'] ?? '/';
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
                <input type="search" name="q" id="dq" placeholder="<?= e(t('nav_search')) ?>" aria-label="<?= e(t('nav_search')) ?>">
                <div class="suggest" id="suggest" hidden></div>
            </form>
            <a class="header-cart" href="<?= u('/keranjang') ?>" aria-label="<?= e(t('cart_title')) ?>">🧺<span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
            <a class="header-fav" href="<?= u('/favorit') ?>" aria-label="<?= e(t('fav_label')) ?>">♥<span class="fav-badge" style="display:none">0</span></a>
            <button class="theme-toggle" id="themeToggle" type="button" aria-label="<?= e(t('theme_toggle')) ?>" title="<?= e(t('theme_toggle')) ?>">🌙</button>
            <div class="lang-switch" role="group" aria-label="Language">
                <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>" hreflang="<?= $lg ?>"><?= e(t('lang_' . $lg)) ?></a>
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
            <button type="submit">🔍</button>
        </form>
        <a href="<?= u('/') ?>"><?= e(t('nav_home')) ?></a>
        <a href="<?= u('/produk') ?>"><?= e(t('nav_products')) ?></a>
        <a href="<?= u('/artikel') ?>"><?= e(t('nav_articles')) ?></a>
        <?php foreach ($navPages as $np): ?>
        <a href="<?= u('/halaman/' . $np['slug']) ?>"><?= e(tf($np, 'title')) ?></a>
        <?php endforeach; ?>
        <a href="<?= u('/kontak') ?>"><?= e(t('nav_contact')) ?></a>
        <a href="<?= u('/keranjang') ?>">🧺 <?= e(t('cart_title')) ?></a>
        <div class="lang-switch m-lang">
            <?php foreach (['id', 'en', 'zh'] as $lg): ?>
            <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"><?= e(t('lang_' . $lg)) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
