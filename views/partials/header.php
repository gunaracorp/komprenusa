<?php
/**
 * KOMPRESA — Signature Refined storefront header.
 * A single, structured mega-menu on desktop and a dedicated
 * accessible side drawer for tablet and mobile layouts.
 */
$navCatalogActive = active_nav('/produk')
    || active_nav('/kategori')
    || active_nav('/merek')
    || active_nav('/bundling')
    || active_nav('/area-layanan');
$navMoreLabel = ['id' => 'Informasi', 'en' => 'Information', 'zh' => '信息'][$lang] ?? 'Informasi';
$navCatalogLabel = ['id' => 'Katalog', 'en' => 'Catalog', 'zh' => '产品目录'][$lang] ?? 'Katalog';
$headerCopy = [
    'id' => [
        'ribbon' => ['KOMPRESOR AC', 'SPAREPART AC', 'KOMPONEN PENDINGIN', 'PILIH PRODUK SESUAI KEBUTUHAN'],
        'catalog' => 'Jelajahi katalog',
        'services' => 'Kebutuhan & pengiriman',
        'information' => 'Pusat informasi',
        'eyebrow' => 'KATALOG KOMPRESORNUSA',
        'headline' => 'Temukan komponen yang tepat.',
        'description' => 'Jelajahi kompresor AC, sparepart, merek, dan kebutuhan sistem pendingin dalam satu katalog.',
        'all_products' => 'Lihat seluruh produk',
        'menu' => 'Menu navigasi',
        'close' => 'Tutup menu',
        'search' => 'Cari produk, merek, atau SKU',
        'cart' => 'Buka keranjang',
    ],
    'en' => [
        'ribbon' => ['AIR CONDITIONING COMPRESSORS', 'AC SPARE PARTS', 'COOLING COMPONENTS', 'FIND THE RIGHT PART FOR YOUR NEEDS'],
        'catalog' => 'Explore the catalog',
        'services' => 'Solutions & delivery',
        'information' => 'Information',
        'eyebrow' => 'KOMPRESORNUSA CATALOG',
        'headline' => 'Find the right component.',
        'description' => 'Explore AC compressors, spare parts, brands, and cooling system essentials in one catalog.',
        'all_products' => 'Browse all products',
        'menu' => 'Navigation menu',
        'close' => 'Close menu',
        'search' => 'Search products, brands, or SKU',
        'cart' => 'Open cart',
    ],
    'zh' => [
        'ribbon' => ['空调压缩机', '空调配件', '制冷系统组件', '按需求查找合适的产品'],
        'catalog' => '浏览产品目录',
        'services' => '产品与配送',
        'information' => '信息中心',
        'eyebrow' => 'KOMPRESORNUSA 产品目录',
        'headline' => '找到合适的组件。',
        'description' => '在一个目录中浏览空调压缩机、配件、品牌及制冷系统组件。',
        'all_products' => '浏览全部产品',
        'menu' => '导航菜单',
        'close' => '关闭菜单',
        'search' => '搜索产品、品牌或 SKU',
        'cart' => '打开购物车',
    ],
];
$hc = $headerCopy[$lang] ?? $headerCopy['id'];
?>
<header class="site-header" id="siteHeader">
    <div class="header-ribbon">
        <div class="wrap header-ribbon-inner">
            <span class="ribbon-brand"><span class="ribbon-brand-mark" aria-hidden="true"></span>KOMPRESORNUSA</span>
            <span class="header-visually-hidden"><?= e(implode(' · ', $hc['ribbon'])) ?></span>
            <div class="ribbon-viewport" aria-hidden="true">
                <div class="header-ribbon-track">
                    <?php for ($copy = 0; $copy < 2; $copy++): ?>
                    <div class="header-ribbon-group"<?= $copy === 1 ? ' aria-hidden="true"' : '' ?>>
                        <?php foreach ($hc['ribbon'] as $item): ?>
                        <span class="ribbon-item"><?= e($item) ?></span>
                        <span class="ribbon-separator" aria-hidden="true">/</span>
                        <?php endforeach; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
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
                <summary class="nav-item nav-trigger" aria-controls="catalogMegaMenu" aria-expanded="false">
                    <span><?= e(t('nav_products')) ?></span>
                    <span class="nav-caret" aria-hidden="true"></span>
                </summary>

                <div class="nav-mega-panel" id="catalogMegaMenu">
                    <div class="mega-intro">
                        <span class="mega-eyebrow"><?= e($hc['eyebrow']) ?></span>
                        <h2><?= e($hc['headline']) ?></h2>
                        <p><?= e($hc['description']) ?></p>
                        <a href="<?= u('/produk') ?>" class="mega-feature-link">
                            <?= e($hc['all_products']) ?><span aria-hidden="true">↗</span>
                        </a>
                    </div>

                    <div class="mega-panel-body">
                        <section class="mega-column">
                            <h3><?= e($hc['catalog']) ?></h3>
                            <a class="mega-row <?= active_nav('/produk') ? 'active' : '' ?>" href="<?= u('/produk') ?>">
                                <span class="mega-index">01</span><span class="mega-row-label"><?= e(t('nav_products')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                            </a>
                            <a class="mega-row <?= active_nav('/kategori') ? 'active' : '' ?>" href="<?= u('/kategori') ?>">
                                <span class="mega-index">02</span><span class="mega-row-label"><?= e(t('nav_categories')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                            </a>
                            <a class="mega-row <?= active_nav('/merek') ? 'active' : '' ?>" href="<?= u('/merek') ?>">
                                <span class="mega-index">03</span><span class="mega-row-label"><?= e(t('nav_brands')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                            </a>
                        </section>

                        <section class="mega-column">
                            <h3><?= e($hc['services']) ?></h3>
                            <a class="mega-row <?= active_nav('/bundling') ? 'active' : '' ?>" href="<?= u('/bundling') ?>">
                                <span class="mega-index">04</span><span class="mega-row-label"><?= e(t('bundling_title')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                            </a>
                            <a class="mega-row <?= active_nav('/area-layanan') ? 'active' : '' ?>" href="<?= u('/area-layanan') ?>">
                                <span class="mega-index">05</span><span class="mega-row-label"><?= e(t('nav_area')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                            </a>
                        </section>

                        <section class="mega-column mega-information">
                            <h3><?= e($hc['information']) ?></h3>
                            <?php if (!empty($navPages)): ?>
                                <?php foreach ($navPages as $i => $np): ?>
                                <a class="mega-row <?= active_nav('/halaman/' . $np['slug']) ? 'active' : '' ?>" href="<?= u('/halaman/' . $np['slug']) ?>">
                                    <span class="mega-index"><?= e(str_pad((string)($i + 6), 2, '0', STR_PAD_LEFT)) ?></span><span class="mega-row-label"><?= e(tf($np, 'title')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                                </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a class="mega-row <?= active_nav('/artikel') ? 'active' : '' ?>" href="<?= u('/artikel') ?>">
                                    <span class="mega-index">06</span><span class="mega-row-label"><?= e(t('nav_articles')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                                </a>
                                <a class="mega-row <?= active_nav('/kontak') ? 'active' : '' ?>" href="<?= u('/kontak') ?>">
                                    <span class="mega-index">07</span><span class="mega-row-label"><?= e(t('nav_contact')) ?></span><span class="mega-arrow" aria-hidden="true">↗</span>
                                </a>
                            <?php endif; ?>
                        </section>
                    </div>
                </div>
            </details>

            <a href="<?= u('/artikel') ?>" class="nav-item nav-link <?= active_nav('/artikel') ? 'active' : '' ?>"<?= active_nav('/artikel') ? ' aria-current="page"' : '' ?>>
                <span><?= e(t('nav_articles')) ?></span>
            </a>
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

            <a class="hchip header-cart" href="<?= u('/keranjang') ?>" aria-label="<?= e($hc['cart']) ?>" title="<?= e($hc['cart']) ?>">
                <?= icon_svg('cart') ?><span class="cart-badge" id="cartBadge" style="display:none">0</span>
            </a>

            <div class="lang-switch" role="group" aria-label="Language">
                <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"
                   hreflang="<?= $lg ?>" lang="<?= $lg === 'zh' ? 'zh-CN' : $lg ?>"
                   title="<?= e(t('lang_' . $lg)) ?>"<?= $lg === $lang ? ' aria-current="true"' : '' ?>><?= e($langShort[$lg]) ?></a>
                <?php endforeach; ?>
            </div>

            <button class="burger" id="burger" type="button"
                    aria-label="<?= e($hc['menu']) ?>" data-open-label="<?= e($hc['menu']) ?>"
                    data-close-label="<?= e($hc['close']) ?>" aria-expanded="false"
                    aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="nav-scrim" id="navScrim" aria-hidden="true"></div>
    <aside class="mobile-nav" id="mobileNav" role="dialog" aria-modal="true"
           aria-hidden="true" aria-label="<?= e($hc['menu']) ?>" inert>
        <div class="m-drawer-head">
            <a href="<?= u('/') ?>" class="m-drawer-brand" aria-label="KompresorNusa">
                <img src="/assets/img/brand/logo-kompresornusa.webp" alt="KompresorNusa"
                     width="145" height="46" loading="eager">
            </a>
            <button class="m-close" id="mobileNavClose" type="button" aria-label="<?= e($hc['close']) ?>">
                <span aria-hidden="true">×</span>
            </button>
        </div>

        <div class="m-drawer-body">
            <form class="m-search" action="<?= u('/produk') ?>" method="get" role="search" autocomplete="off">
                <?= icon_svg('search', 'ic') ?>
                <input type="search" name="q" placeholder="<?= e($hc['search']) ?>" aria-label="<?= e(t('nav_search')) ?>">
                <button type="submit" aria-label="<?= e(t('nav_search')) ?>"><?= icon_svg('search') ?></button>
            </form>

            <p class="m-section-label"><?= e($hc['menu']) ?></p>
            <nav class="m-primary-links" aria-label="Navigasi utama mobile">
                <a href="<?= u('/') ?>" class="<?= active_nav('/') ? 'active' : '' ?>"><?= e(t('nav_home')) ?><span aria-hidden="true">↗</span></a>
                <a href="<?= u('/artikel') ?>" class="<?= active_nav('/artikel') ? 'active' : '' ?>"><?= e(t('nav_articles')) ?><span aria-hidden="true">↗</span></a>
                <a href="<?= u('/kontak') ?>" class="<?= active_nav('/kontak') ? 'active' : '' ?>"><?= e(t('nav_contact')) ?><span aria-hidden="true">↗</span></a>
            </nav>

            <p class="m-section-label"><?= e($navCatalogLabel ?? t('nav_products')) ?></p>
            <details class="m-drop m-catalog-drop">
                <summary aria-expanded="false">
                    <span><?= e(t('nav_products')) ?></span><span class="m-drop-caret" aria-hidden="true"></span>
                </summary>
                <div class="m-drop-content">
                    <a href="<?= u('/produk') ?>" class="<?= active_nav('/produk') ? 'active' : '' ?>"><?= e(t('nav_products')) ?><span aria-hidden="true">↗</span></a>
                    <a href="<?= u('/kategori') ?>" class="<?= active_nav('/kategori') ? 'active' : '' ?>"><?= e(t('nav_categories')) ?><span aria-hidden="true">↗</span></a>
                    <a href="<?= u('/merek') ?>" class="<?= active_nav('/merek') ? 'active' : '' ?>"><?= e(t('nav_brands')) ?><span aria-hidden="true">↗</span></a>
                    <a href="<?= u('/bundling') ?>" class="<?= active_nav('/bundling') ? 'active' : '' ?>"><?= e(t('bundling_title')) ?><span aria-hidden="true">↗</span></a>
                    <a href="<?= u('/area-layanan') ?>" class="<?= active_nav('/area-layanan') ? 'active' : '' ?>"><?= e(t('nav_area')) ?><span aria-hidden="true">↗</span></a>
                </div>
            </details>

            <?php if (!empty($navPages)): ?>
            <p class="m-section-label"><?= e($navMoreLabel) ?></p>
            <details class="m-drop m-info-drop">
                <summary aria-expanded="false">
                    <span><?= e($navMoreLabel) ?></span><span class="m-drop-caret" aria-hidden="true"></span>
                </summary>
                <div class="m-drop-content">
                    <?php foreach ($navPages as $np): ?>
                    <a href="<?= u('/halaman/' . $np['slug']) ?>" class="<?= active_nav('/halaman/' . $np['slug']) ? 'active' : '' ?>">
                        <?= e(tf($np, 'title')) ?><span aria-hidden="true">↗</span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </details>
            <?php endif; ?>

            <div class="m-drawer-footer">
                <a class="m-cart" href="<?= u('/keranjang') ?>">
                    <?= icon_svg('cart') ?><span><?= e(t('cart_title')) ?></span><span aria-hidden="true">↗</span>
                </a>
                <div class="lang-switch m-lang" role="group" aria-label="Language">
                    <?php foreach (['id', 'en', 'zh'] as $lg): ?>
                    <a href="<?= e(lang_switch_url($lg)) ?>" class="<?= $lg === $lang ? 'on' : '' ?>"
                       hreflang="<?= $lg ?>" lang="<?= $lg === 'zh' ? 'zh-CN' : $lg ?>"
                       title="<?= e(t('lang_' . $lg)) ?>"<?= $lg === $lang ? ' aria-current="true"' : '' ?>><?= e($langShort[$lg]) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </aside>
</header>
