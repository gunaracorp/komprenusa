<?php
/**
 * KOMPRESA — Signature storefront navigation.
 * Desktop: utility rail, brand lockup, grouped catalog mega-menu,
 * search, quick actions, language and WhatsApp.
 * Mobile/tablet: focused bar + accessible full-featured navigation drawer.
 */
$navCatalogActive = active_nav('/produk')
    || active_nav('/kategori')
    || active_nav('/merek')
    || active_nav('/bundling')
    || active_nav('/area-layanan');
$navMoreLabel = ['id' => 'Informasi', 'en' => 'Discover', 'zh' => '更多'][$lang] ?? 'Informasi';
$catalogCopy = [
    'id' => [
        'eyebrow' => 'KATALOG TERKURASI',
        'headline' => 'Temukan kebutuhan pendingin Anda',
        'description' => 'Unit kompresor, sparepart, merek, dan paket komponen dalam satu tempat.',
        'all' => 'Lihat semua produk',
        'categories' => 'Jelajahi berdasarkan jenis',
        'brands' => 'Temukan berdasarkan merek',
        'bundles' => 'Unit + sparepart + aksesori',
        'shipping' => 'Jangkauan pengiriman',
    ],
    'en' => [
        'eyebrow' => 'CURATED CATALOG',
        'headline' => 'Find the right cooling components',
        'description' => 'Compressors, spare parts, brands and curated component bundles in one place.',
        'all' => 'Browse all products',
        'categories' => 'Browse by category',
        'brands' => 'Explore by brand',
        'bundles' => 'Units + parts + accessories',
        'shipping' => 'Delivery coverage',
    ],
    'zh' => [
        'eyebrow' => '精选产品目录',
        'headline' => '找到合适的制冷配件',
        'description' => '压缩机、空调配件、品牌与精选组合，一站浏览。',
        'all' => '浏览全部产品',
        'categories' => '按类别浏览',
        'brands' => '按品牌查找',
        'bundles' => '主机 + 配件 + 辅件',
        'shipping' => '配送范围',
    ],
];
$catalogText = $catalogCopy[$lang] ?? $catalogCopy['id'];
?>
<header class="site-header" id="siteHeader">
    <div class="header-utility">
        <div class="wrap utility-inner">
            <span class="utility-note">
                <span class="utility-mark" aria-hidden="true"></span>
                <?= e(setting('tagline_' . $lang)) ?>
            </span>
            <a class="utility-link" href="<?= u('/area-layanan') ?>">
                <?= icon_svg('tag') ?><span><?= e(t('nav_area')) ?></span><span class="utility-arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </div>

    <div class="wrap header-inner">
        <a href="<?= u('/') ?>" class="brand" aria-label="KompresorNusa — Pusat Sparepart AC dan Kompresor AC">
            <img src="/assets/img/brand/logo-kompresornusa.webp"
                 alt="Logo KompresorNusa — Pusat Sparepart AC dan Kompresor AC"
                 width="163" height="52" class="brand-logo" fetchpriority="high">
        </a>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="<?= u('/') ?>" class="nav-item nav-link <?= active_nav('/') ? 'active' : '' ?>"<?= active_nav('/') ? ' aria-current="page"' : '' ?>>
                <span><?= e(t('nav_home')) ?></span>
            </a>

            <details class="header-drop catalog-drop <?= $navCatalogActive ? 'is-current' : '' ?>">
                <summary class="nav-item nav-trigger">
                    <span><?= e(t('nav_products')) ?></span>
                    <span class="nav-caret" aria-hidden="true"></span>
                </summary>
                <div class="nav-mega-panel">
                    <div class="nav-mega-feature">
                        <span class="mega-eyebrow"><?= e($catalogText['eyebrow']) ?></span>
                        <strong><?= e($catalogText['headline']) ?></strong>
                        <p><?= e($catalogText['description']) ?></p>
                        <a href="<?= u('/produk') ?>" class="mega-all">
                            <?= e($catalogText['all']) ?><span aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="nav-mega-links">
                        <a class="mega-link <?= active_nav('/produk') ? 'active' : '' ?>" href="<?= u('/produk') ?>">
                            <span><?= e(t('nav_products')) ?></span><small><?= e($catalogText['all']) ?></small>
                        </a>
                        <a class="mega-link <?= active_nav('/kategori') ? 'active' : '' ?>" href="<?= u('/kategori') ?>">
                            <span><?= e(t('nav_categories')) ?></span><small><?= e($catalogText['categories']) ?></small>
                        </a>
                        <a class="mega-link <?= active_nav('/merek') ? 'active' : '' ?>" href="<?= u('/merek') ?>">
                            <span><?= e(t('nav_brands')) ?></span><small><?= e($catalogText['brands']) ?></small>
                        </a>
                        <a class="mega-link <?= active_nav('/bundling') ? 'active' : '' ?>" href="<?= u('/bundling') ?>">
                            <span><?= e(t('bundling_title')) ?></span><small><?= e($catalogText['bundles']) ?></small>
                        </a>
                        <a class="mega-link <?= active_nav('/area-layanan') ? 'active' : '' ?>" href="<?= u('/area-layanan') ?>">
                            <span><?= e(t('nav_area')) ?></span><small><?= e($catalogText['shipping']) ?></small>
                        </a>
                    </div>
                </div>
            </details>

            <a href="<?= u('/artikel') ?>" class="nav-item nav-link <?= active_nav('/artikel') ? 'active' : '' ?>"<?= active_nav('/artikel') ? ' aria-current="page"' : '' ?>>
                <span><?= e(t('nav_articles')) ?></span>
            </a>

            <?php if (!empty($navPages)): ?>
            <details class="header-drop info-drop <?= array_reduce($navPages, static fn($active, $page) => $active || active_nav('/halaman/' . $page['slug']), false) ? 'is-current' : '' ?>">
                <summary class="nav-item nav-trigger">
                    <span><?= e($navMoreLabel) ?></span>
                    <span class="nav-caret" aria-hidden="true"></span>
                </summary>
                <div class="nav-info-panel">
                    <?php foreach ($navPages as $np): ?>
                    <a href="<?= u('/halaman/' . $np['slug']) ?>" class="<?= active_nav('/halaman/' . $np['slug']) ? 'active' : '' ?>">
                        <?= e(tf($np, 'title')) ?><span aria-hidden="true">→</span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </details>
            <?php endif; ?>

            <a href="<?= u('/kontak') ?>" class="nav-item nav-link <?= active_nav('/kontak') ? 'active' : '' ?>"<?= active_nav('/kontak') ? ' aria-current="page"' : '' ?>>
                <span><?= e(t('nav_contact')) ?></span>
            </a>
        </nav>

        <div class="header-actions">
            <form class="d-search" action="<?= u('/produk') ?>" method="get" role="search" autocomplete="off">
                <?= icon_svg('search', 'ic search-ic') ?>
                <input type="search" name="q" id="dq"
                       placeholder="<?= e(t('nav_search_short')) ?>"
                       aria-label="<?= e(t('nav_search')) ?>">
                <div class="suggest" id="suggest" hidden></div>
            </form>

            <a class="hchip header-cart" href="<?= u('/keranjang') ?>" aria-label="<?= e(t('cart_title')) ?>" title="<?= e(t('cart_title')) ?>">
                <?= icon_svg('cart') ?><span class="cart-badge" id="cartBadge" style="display:none">0</span>
            </a>
            <a class="hchip header-fav" href="<?= u('/favorit') ?>" aria-label="<?= e(t('fav_label')) ?>" title="<?= e(t('fav_label')) ?>">
                <?= icon_svg('heart') ?><span class="fav-badge" style="display:none">0</span>
            </a>

            <div class="lang-switch" role="group" aria-label="Language">
                <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"
                   hreflang="<?= $lg ?>" lang="<?= $lg === 'zh' ? 'zh-CN' : $lg ?>"
                   title="<?= e(t('lang_' . $lg)) ?>"<?= $lg === $lang ? ' aria-current="true"' : '' ?>><?= e($langShort[$lg]) ?></a>
                <?php endforeach; ?>
            </div>

            <a class="header-wa" target="_blank" rel="noopener"
               href="<?= e(wa_link(setting('wa_number'), t('hero_sub'), true)) ?>">
                <?= icon_svg('wa') ?><span>WhatsApp</span>
            </a>

            <button class="burger" id="burger" type="button"
                    aria-label="Buka navigasi utama" aria-expanded="false"
                    aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="nav-scrim" id="navScrim" aria-hidden="true"></div>
    <div class="mobile-nav" id="mobileNav" role="dialog" aria-modal="true"
         aria-hidden="true" aria-label="Menu navigasi utama">
        <form class="m-search" action="<?= u('/produk') ?>" method="get" role="search">
            <?= icon_svg('search', 'ic') ?>
            <input type="search" name="q" placeholder="<?= e(t('nav_search')) ?>" aria-label="<?= e(t('nav_search')) ?>">
            <button type="submit" aria-label="<?= e(t('nav_search')) ?>"><?= icon_svg('search') ?></button>
        </form>

        <p class="m-section-label"><?= e(t('nav_home')) ?></p>
        <nav class="m-list" aria-label="Navigasi utama mobile">
            <a href="<?= u('/') ?>" class="<?= active_nav('/') ? 'active' : '' ?>">
                <?= icon_svg('home') ?><span><?= e(t('nav_home')) ?></span>
            </a>
            <a href="<?= u('/produk') ?>" class="<?= active_nav('/produk') ? 'active' : '' ?>">
                <?= icon_svg('box') ?><span><?= e(t('nav_products')) ?></span>
            </a>
            <a href="<?= u('/artikel') ?>" class="<?= active_nav('/artikel') ? 'active' : '' ?>">
                <?= icon_svg('tag') ?><span><?= e(t('nav_articles')) ?></span>
            </a>
            <a href="<?= u('/kontak') ?>" class="<?= active_nav('/kontak') ? 'active' : '' ?>">
                <?= icon_svg('mail') ?><span><?= e(t('nav_contact')) ?></span>
            </a>
        </nav>

        <p class="m-section-label"><?= e(t('nav_categories')) ?> &amp; <?= e(t('nav_brands')) ?></p>
        <div class="m-shortcuts">
            <a href="<?= u('/kategori') ?>" class="<?= active_nav('/kategori') ? 'active' : '' ?>">
                <span><?= e(t('nav_categories')) ?></span><b aria-hidden="true">↗</b>
            </a>
            <a href="<?= u('/merek') ?>" class="<?= active_nav('/merek') ? 'active' : '' ?>">
                <span><?= e(t('nav_brands')) ?></span><b aria-hidden="true">↗</b>
            </a>
            <a href="<?= u('/bundling') ?>" class="<?= active_nav('/bundling') ? 'active' : '' ?>">
                <span><?= e(t('bundling_title')) ?></span><b aria-hidden="true">↗</b>
            </a>
            <a href="<?= u('/area-layanan') ?>" class="<?= active_nav('/area-layanan') ? 'active' : '' ?>">
                <span><?= e(t('nav_area')) ?></span><b aria-hidden="true">↗</b>
            </a>
        </div>

        <?php if (!empty($navPages)): ?>
        <p class="m-section-label"><?= e($navMoreLabel) ?></p>
        <nav class="m-pages" aria-label="<?= e($navMoreLabel) ?>">
            <?php foreach ($navPages as $np): ?>
            <a href="<?= u('/halaman/' . $np['slug']) ?>" class="<?= active_nav('/halaman/' . $np['slug']) ? 'active' : '' ?>">
                <?= e(tf($np, 'title')) ?><span aria-hidden="true">→</span>
            </a>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>

        <div class="m-actions-row">
            <a href="<?= u('/keranjang') ?>"><?= icon_svg('cart') ?><span><?= e(t('cart_title')) ?></span></a>
            <a href="<?= u('/favorit') ?>"><?= icon_svg('heart') ?><span><?= e(t('fav_label')) ?></span></a>
        </div>

        <div class="lang-switch m-lang" role="group" aria-label="Language">
            <?php foreach (['id', 'en', 'zh'] as $lg): ?>
            <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"
               hreflang="<?= $lg ?>" lang="<?= $lg === 'zh' ? 'zh-CN' : $lg ?>"
               title="<?= e(t('lang_' . $lg)) ?>"><?= e($langShort[$lg]) ?></a>
            <?php endforeach; ?>
        </div>

        <a class="m-wa" target="_blank" rel="noopener"
           href="<?= e(wa_link(setting('wa_number'), t('hero_sub'), true)) ?>">
            <?= icon_svg('wa') ?><span>WhatsApp</span>
        </a>
    </div>
</header>
