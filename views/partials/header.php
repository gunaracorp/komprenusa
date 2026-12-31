<?php
/**
 * Header storefront — v1.18.0 «CENDERAWASIH EMAS» — standar internasional.
 * Identitas: logo resmi KompresorNusa (lockup horizontal, webp ringan 34KB)
 * + palet biru-hijau yang disarikan langsung dari logo (sampling piksel).
 * Desktop : logo · nav berikon · pencarian · keranjang · favorit · bahasa · CTA WhatsApp.
 * Mobile  : bar ramping 58px (safe-area) + drawer penuh fitur (search besar,
 *           nav berikon, bahasa, keranjang, favorit, CTA WA) + scrim + Esc +
 *           klik-luar menutup + scroll-lock. Hormat prefers-reduced-motion.
 * Ikon SVG inline (icon_svg) — anti "??" di semua perangkat.
 */
$pathNow = $GLOBALS['__route_path'] ?? '/';
$langShort = ['id' => 'ID', 'en' => 'EN', 'zh' => '中文'];
?>
<header class="site-header" id="siteHeader">
    <div class="wrap header-inner">
        <a href="<?= u('/') ?>" class="brand" aria-label="KompresorNusa — Pusat Sparepart AC &amp; Kompresor AC">
            <img src="/assets/img/brand/logo-kompresornusa.webp" alt="Logo KompresorNusa — Pusat Sparepart AC &amp; Kompresor AC"
                 width="163" height="52" class="brand-logo" fetchpriority="high">
        </a>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="<?= u('/') ?>" class="<?= active_nav('/') ? 'active' : '' ?>"><?= icon_svg('home') ?><span><?= e(t('nav_home')) ?></span></a>
            <a href="<?= u('/produk') ?>" class="<?= active_nav('/produk') ? 'active' : '' ?>"><?= icon_svg('box') ?><span><?= e(t('nav_products')) ?></span></a>
            <a href="<?= u('/artikel') ?>" class="<?= active_nav('/artikel') ? 'active' : '' ?>"><?= icon_svg('tag') ?><span><?= e(t('nav_articles')) ?></span></a>
            <?php foreach ($navPages as $np): ?>
            <a href="<?= u('/halaman/' . $np['slug']) ?>"><?= e(tf($np, 'title')) ?></a>
            <?php endforeach; ?>
            <a href="<?= u('/kontak') ?>" class="<?= active_nav('/kontak') ? 'active' : '' ?>"><?= icon_svg('mail') ?><span><?= e(t('nav_contact')) ?></span></a>
        </nav>

        <div class="header-actions">
            <form class="d-search" action="<?= u('/produk') ?>" method="get" role="search" autocomplete="off">
                <?= icon_svg('search', 'ic search-ic') ?>
                <input type="search" name="q" id="dq" placeholder="<?= e(t('nav_search_short')) ?>" aria-label="<?= e(t('nav_search')) ?>">
                <div class="suggest" id="suggest" hidden></div>
            </form>
            <a class="hchip header-cart" href="<?= u('/keranjang') ?>" aria-label="<?= e(t('cart_title')) ?>"><?= icon_svg('cart') ?><span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
            <a class="hchip header-fav" href="<?= u('/favorit') ?>" aria-label="<?= e(t('fav_label')) ?>"><?= icon_svg('heart') ?><span class="fav-badge" style="display:none">0</span></a>
            <div class="lang-switch" role="group" aria-label="Language">
                <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>" hreflang="<?= $lg ?>" title="<?= e(t('lang_' . $lg)) ?>"><?= e($langShort[$lg]) ?></a>
                <?php endforeach; ?>
            </div>
            <a class="header-wa" target="_blank" rel="noopener"
               href="<?= e(wa_link(setting('wa_number'), t('hero_sub'), true)) ?>"><?= icon_svg('wa') ?><span>WhatsApp</span></a>
            <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <?php /* Scrim + drawer mobile — dikelola kompresa.js (Esc / klik-luar / scroll-lock) */ ?>
    <div class="nav-scrim" id="navScrim" aria-hidden="true"></div>
    <div class="mobile-nav" id="mobileNav" role="dialog" aria-label="Menu navigasi">
        <form class="m-search" action="<?= u('/produk') ?>" method="get" role="search">
            <?= icon_svg('search', 'ic') ?>
            <input type="search" name="q" placeholder="<?= e(t('nav_search')) ?>" aria-label="<?= e(t('nav_search')) ?>">
            <button type="submit" aria-label="<?= e(t('nav_search')) ?>"><?= icon_svg('search') ?></button>
        </form>
        <nav class="m-list" aria-label="Navigasi mobile">
            <a href="<?= u('/') ?>" class="<?= active_nav('/') ? 'active' : '' ?>"><?= icon_svg('home') ?><span><?= e(t('nav_home')) ?></span></a>
            <a href="<?= u('/produk') ?>" class="<?= active_nav('/produk') ? 'active' : '' ?>"><?= icon_svg('box') ?><span><?= e(t('nav_products')) ?></span></a>
            <a href="<?= u('/artikel') ?>" class="<?= active_nav('/artikel') ? 'active' : '' ?>"><?= icon_svg('tag') ?><span><?= e(t('nav_articles')) ?></span></a>
            <?php foreach ($navPages as $np): ?>
            <a href="<?= u('/halaman/' . $np['slug']) ?>"><?= e(tf($np, 'title')) ?></a>
            <?php endforeach; ?>
            <a href="<?= u('/kontak') ?>" class="<?= active_nav('/kontak') ? 'active' : '' ?>"><?= icon_svg('mail') ?><span><?= e(t('nav_contact')) ?></span></a>
        </nav>
        <div class="m-row2">
            <a href="<?= u('/keranjang') ?>"><?= icon_svg('cart') ?><span><?= e(t('cart_title')) ?></span></a>
            <a href="<?= u('/favorit') ?>"><?= icon_svg('heart') ?><span><?= e(t('fav_label')) ?></span></a>
        </div>
        <div class="lang-switch m-lang" role="group" aria-label="Language">
            <?php foreach (['id', 'en', 'zh'] as $lg): ?>
            <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>" hreflang="<?= $lg ?>"><?= e($langShort[$lg]) ?></a>
            <?php endforeach; ?>
        </div>
        <a class="m-wa" target="_blank" rel="noopener"
           href="<?= e(wa_link(setting('wa_number'), t('hero_sub'), true)) ?>"><?= icon_svg('wa') ?><span>WhatsApp</span></a>
    </div>
</header>
