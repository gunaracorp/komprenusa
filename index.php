<?php
/**
 * KOMPRESA CMS — Front Controller Storefront
 * ------------------------------------------
 * Semua request lewat sini. Router mendukung:
 *   1. Pretty URL   : /produk/daikin-ftkc25tvm4      (mod_rewrite via .htaccess)
 *   2. PATH_INFO    : /index.php/produk/daikin-...   (tanpa mod_rewrite)
 *   3. Query param  : /index.php?r=/produk/daikin-... (fallback terakhir)
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

/* ---------- Jalankan installer bila belum terpasang ---------- */
if ((cfg()['installed'] ?? false) !== true && basename($_SERVER['SCRIPT_NAME']) !== 'install.php') {
    header('Location: /install.php');
    exit;
}

/* ---------- Route path parsing ---------- */

function route_path(): string
{
    if (isset($_GET['r'])) {
        return '/' . trim((string)$_GET['r'], '/');
    }
    $uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    // buang /index.php prefix (mode PATH_INFO)
    $uri = preg_replace('~^/index\.php(?=/|$)~', '', $uri) ?? $uri;
    return '/' . trim($uri, '/');
}

$path = route_path();
$GLOBALS['__route_path'] = $path;

/* ---------- Bridge panel admin ----------
   Apache: .htaccess mengarahkan /admin/* ke admin/index.php.
   Bridge ini menjamin /admin tetap hidup di nginx, PHP built-in server,
   dan mode force_no_rewrite (/index.php/admin/...). */
if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    $_SERVER['SCRIPT_NAME'] = '/admin/index.php';
    $_SERVER['REQUEST_URI'] = $path . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : '');
    require __DIR__ . '/admin/index.php';
    exit;
}

/* ---------- Endpoint file SEO (tanpa layout) ---------- */

if ($path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    echo sitemap_xml();
    exit;
}
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo robots_txt();
    exit;
}
if ($path === '/status.json') {
    /* Health check untuk monitoring uptime (Roadmap #10) — tidak diindeks */
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Robots-Tag: noindex');
    try {
        db()->query('SELECT 1');
        $dbOk = true;
    } catch (Throwable) {
        $dbOk = false;
    }
    echo json_encode([
        'service'  => 'KOMPRESA CMS',
        'version'  => KOMPRESA_VERSION,
        'codename' => KOMPRESA_CODENAME,
        'database' => $dbOk ? 'ok' : 'error',
        'php'      => PHP_VERSION,
        'time'     => date('c'),
    ], JSON_UNESCAPED_SLASHES);
    exit;
}
if ($path === '/feed.xml' || $path === '/rss.xml') {
    header('Content-Type: application/rss+xml; charset=UTF-8');
    echo feed_xml();
    exit;
}
if ($path === '/sitemap-index.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    echo sitemap_index_xml();
    exit;
}
if (preg_match('~^/sitemap-produk-(\d+)\.xml$~', $path, $smN)) {
    header('Content-Type: application/xml; charset=UTF-8');
    echo sitemap_products_xml((int)$smN[1]);
    exit;
}
if ($path === '/sitemap-gambar.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    echo sitemap_gambar_xml();
    exit;
}
if ($path === '/llms.txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo llms_txt();
    exit;
}

/* ---------- Maintenance mode ---------- */
if (setting('maintenance') === '1' && !admin_logged_in() && $path !== '/admin/login') {
    http_response_code(503);
    require KOMPRESA_ROOT . '/views/maintenance.php';
    exit;
}

/* ---------- Redirect manager (301/302 dari admin) ---------- */
$red = redirect_lookup($path);
if ($red) {
    header('Location: ' . u($red['to_path']), true, (int)$red['type'] ?: 301);
    exit;
}

/* ---------- Helper view ---------- */

function view(string $template, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require KOMPRESA_ROOT . '/views/' . $template . '.php';
    $content = ob_get_clean();
    require KOMPRESA_ROOT . '/views/layout.php';
}

function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require KOMPRESA_ROOT . '/views/partials/' . $name . '.php';
}

/* ---------- Maintenance laman ---------- */

$seg  = explode('/', trim($path, '/'));
/* URL subbahasa /en/ /zh/ (Roadmap #51) — prefix selalu diterima agar tautan
   lama/bookmark/validator tidak pernah 404 (bug fix v1.4.0: sebelumnya
   /en/ 404 ketika setting sublang_urls = 0). Setting sublang_urls hanya
   mengatur BENTUK URL yang dihasilkan (prefix vs ?lang=), bukan penerimaan. */
if (in_array(($seg[0] ?? ''), ['en', 'zh'], true) && (count($seg) === 1 || $seg[1] !== '')) {
    $_GET['lang'] = $seg[0];
    array_shift($seg);
    $path = '/' . implode('/', $seg);
    $GLOBALS['__route_path'] = $path;
}
$lang = current_lang();

/* Pageview agregat harian (Roadmap #64) — tanpa PII, hanya hitung per path */
view_stats_hit($path, 'page');

seo_set([
    'alternates' => seo_alternates($path),
]);

switch (true) {

    /* Home */
    case $path === '/':
        /* Query cache beranda 10 menit (Roadmap #17) — tekan beban DB saat trafik naik */
        $stats = cache_get('home_counts');
        if ($stats === null) {
            $stats = catalog_counts();
            cache_set('home_counts', $stats);
        }
        $cats = all_categories();
        $featured = cache_get('home_featured');
        if ($featured === null) {
            $featured = home_featured(8);
            cache_set('home_featured', $featured);
        }
        $newest = cache_get('home_newest');
        if ($newest === null) {
            $newest = home_newest(4);
            cache_set('home_newest', $newest);
        }
        $deals = cache_get('home_deals');
        if ($deals === null) {
            $deals = home_deals(4);
            cache_set('home_deals', $deals);
        }
        $bestsellers = cache_get('home_bestsellers');
        if ($bestsellers === null) {
            $bestsellers = home_bestsellers(4);
            cache_set('home_bestsellers', $bestsellers);
        }
        $brands      = all_brands();
        $faqs        = all_faqs();
        $testis      = approved_testimonials(6);
        $articles    = articles_list(1, 3)['items'];
        seo_set([
            'title'       => setting('site_name') . ' — ' . t('hero_title_1') . ' ' . t('hero_title_2'),
            'description' => setting('meta_default_' . $lang),
            'jsonld'      => [jsonld_organization(), jsonld_website(), jsonld_faq($faqs)],
        ]);
        view('home', compact('stats', 'cats', 'featured', 'newest', 'deals', 'bestsellers', 'brands', 'faqs', 'testis', 'articles'));
        break;

    /* Katalog */
    case $path === '/produk':
        $f = [
            'q'        => trim((string)($_GET['q'] ?? '')),
            'kategori' => (string)($_GET['kategori'] ?? ''),
            'merek'    => (string)($_GET['merek'] ?? ''),
            'sort'     => (string)($_GET['sort'] ?? 'terbaru'),
            'min'      => $_GET['min'] ?? '',
            'max'      => $_GET['max'] ?? '',
            'avail'    => (string)($_GET['avail'] ?? ''),   /* Roadmap #33 */
            'page'     => max(1, (int)($_GET['p'] ?? 1)),
        ];
        $result = catalog_query($f, 12);
        $cats   = all_categories();
        $brands = all_brands();
        $totalProducts = catalog_counts()['products'];
        seo_set([
            'title'       => $f['q'] !== '' ? t('nav_search') . ' "' . $f['q'] . '" — ' . t('catalog_title') : t('catalog_title'),
            'description' => t('catalog_title') . ' KOMPRESA — ' . $totalProducts . ' produk, 42 merek dunia. ' . t('hero_sub'),
            'jsonld'      => [jsonld_organization(), jsonld_itemlist(t('catalog_title'), $result['items'])],
            'noindex'     => $f['q'] !== '' || $f['page'] > 1,
        ]);
        view('catalog', array_merge(['f' => $f], $result, ['cats' => $cats, 'brands' => $brands]));
        break;

    /* Detail produk */
    case count($seg) === 2 && $seg[0] === 'produk' && $seg[1] !== '':
        $p = product_by_slug(urldecode($seg[1]));
        if (!$p) {
            not_found_404();
            break;
        }
        bump_views('products', (int)$p['id']);
        $related = product_related($p, 4);
        $waText  = wa_order_text($p);
        seo_set([
            'title'       => tf($p, 'name') . ' — ' . ($p['brand_name'] ?: 'KOMPRESA') . ' | ' . t('nav_products'),
            'description' => excerpt_of(tf($p, 'short') ?: tf($p, 'desc'), 160),
            'og_type'     => 'product',
            'og_image'    => image_url(product_first_image($p['images'] ?? null)),
            'jsonld'      => [
                jsonld_organization(),
                jsonld_breadcrumbs([t('home') => '/', $p['category_name_id'] ?? t('nav_products') => u('/produk'), tf($p, 'name') => null]),
                jsonld_product($p),
            ],
        ]);
        view('product', ['p' => $p, 'related' => $related, 'waText' => $waText]);
        break;

    /* Landing kategori */
    case count($seg) === 2 && $seg[0] === 'kategori' && $seg[1] !== '':
        $cat = category_by_slug(urldecode($seg[1]));
        if (!$cat) {
            not_found_404();
            break;
        }
        $f      = ['kategori' => $cat['slug'], 'sort' => (string)($_GET['sort'] ?? 'terbaru'), 'page' => max(1, (int)($_GET['p'] ?? 1))];
        $result = catalog_query($f, 12);
        $brands = all_brands();
        /* FAQ per kategori → JSON-LD FAQPage di landing kategori (Roadmap #60) */
        $kfaqs  = faqs_for_category((int)$cat['id']);
        $jld    = [
            jsonld_organization(),
            jsonld_breadcrumbs([t('home') => '/', t('nav_products') => '/produk', tf($cat, 'name') => null]),
            jsonld_itemlist(tf($cat, 'name'), $result['items']),
        ];
        if ($kfaqs) {
            $jld[] = jsonld_faq($kfaqs);
        }
        /* Template judul per kategori (Roadmap #29): {nama} & {site}; kosong = bawaan */
        $catTitle = trim((string)($cat['title_pattern'] ?? ''));
        seo_set([
            'title'       => $catTitle !== ''
                ? str_replace(['{nama}', '{site}'], [tf($cat, 'name'), setting('site_name')], $catTitle)
                : (tf($cat, 'name') . ' — ' . t('catalog_title')),
            'title_full'  => $catTitle !== '',
            'description' => excerpt_of(tf($cat, 'desc') ?: t('catalog_title') . ' ' . tf($cat, 'name') . ' di KOMPRESA. Garansi resmi, kirim se-Indonesia.', 160),
            'jsonld'      => $jld,
        ]);
        view('catalog', array_merge(['f' => $f, 'cat' => $cat, 'kfaqs' => $kfaqs], $result, ['cats' => all_categories(), 'brands' => $brands]));
        break;

    /* Landing merek */
    case count($seg) === 2 && $seg[0] === 'merek' && $seg[1] !== '':
        $brand = brand_by_slug(urldecode($seg[1]));
        if (!$brand) {
            not_found_404();
            break;
        }
        $f      = ['merek' => $brand['slug'], 'sort' => (string)($_GET['sort'] ?? 'terbaru'), 'page' => max(1, (int)($_GET['p'] ?? 1))];
        $result = catalog_query($f, 12);
        $cats   = all_categories();
        seo_set([
            'title'       => $brand['name'] . ' — Distributor Resmi ' . $brand['name'],
            'description' => excerpt_of(tf($brand, 'desc') ?: t('catalog_title') . ' ' . $brand['name'] . ' — garansi resmi & harga grosir di KOMPRESA.', 160),
            'jsonld'      => [
                jsonld_organization(),
                jsonld_breadcrumbs([t('home') => '/', t('nav_products') => '/produk', $brand['name'] => null]),
                jsonld_itemlist($brand['name'], $result['items']),
            ],
        ]);
        view('catalog', array_merge(['f' => $f, 'brand' => $brand], $result, ['cats' => $cats, 'brands' => all_brands()]));
        break;

    /* Daftar artikel */
    case $path === '/artikel':
        $list    = articles_list(max(1, (int)($_GET['p'] ?? 1)), 9);
        $tags    = article_tags();
        seo_set([
            'title'       => t('sec_articles'),
            'description' => t('sec_articles_sub') . ' KOMPRESA — kompresor AC, sparepart, refrigerant.',
            'jsonld'      => [jsonld_organization()],
        ]);
        view('articles', ['list' => $list, 'tags' => $tags]);
        break;

    /* Detail artikel */
    case count($seg) === 2 && $seg[0] === 'artikel' && $seg[1] !== '':
        $a = article_by_slug(urldecode($seg[1]));
        if (!$a) {
            not_found_404();
            break;
        }
        bump_views('articles', (int)$a['id']);
        $related = article_related($a, 3);
        seo_set([
            'title'       => tf($a, 'title'),
            'description' => excerpt_of(tf($a, 'excerpt') ?: tf($a, 'content'), 160),
            'og_type'     => 'article',
            'og_image'    => image_url($a['cover']),
            'jsonld'      => [
                jsonld_organization(),
                jsonld_breadcrumbs([t('home') => '/', t('nav_articles') => '/artikel', tf($a, 'title') => null]),
                jsonld_article($a),
            ],
        ]);
        view('article', ['a' => $a, 'related' => $related]);
        break;

    /* Tentang Kami — company profile anak usaha PT Sentra Indoklima */
    case $path === '/halaman/tentang-kami':
        header('Location: ' . u('/tentang-kami'), true, 301);
        exit;
    case $path === '/tentang-kami':
        $brands = db()->query('SELECT name FROM brands ORDER BY name')->fetchAll();
        $faq    = [];
        if ($lang === 'en') {
            $faq = [['Is KOMPRESA part of PT Sentra Indoklima?', 'Yes — a subsidiary, legally backed by SK Kemenkumham AHU-028664.AH.01.30.Year 2023 and NIB 1804230062249.'],
                    ['Why are prices not displayed?', 'Pricing depends on specification, volume and project scale — we quote precisely via WhatsApp, usually within minutes.'],
                    ['Do you ship outside Jakarta?', 'Yes — nationwide across Indonesia with packing designed for fragile parts.'],
                    ['Can I buy in bulk for projects?', 'Yes — contractors, building management and resellers get tiered pricing.']];
        } elseif ($lang === 'zh') {
            $faq = [['KOMPRESA 是 PT Sentra Indoklima 的一部分吗？', '是的——是其子公司，法律与人权部批文 AHU-028664.AH.01.30.Tahun 2023，NIB 1804230062249。'],
                    ['为什么网站不显示价格？', '价格随规格、数量与项目规模而异——通过 WhatsApp 按需求精确报价，通常几分钟内回复。'],
                    ['雅加达以外可以发货吗？', '可以——全国配送，易碎件专门包装。'],
                    ['可以项目批量采购吗？', '可以——承包商、物业管理与经销商享阶梯价格。']];
        } else {
            $faq = [['Apakah KOMPRESA bagian dari PT Sentra Indoklima?', 'Ya — anak usaha PT Sentra Indoklima, didukung SK Kemenkumham AHU-028664.AH.01.30.Tahun 2023 dan NIB 1804230062249.'],
                    ['Mengapa harga tidak ditampilkan?', 'Harga menyesuaikan spesifikasi, volume, dan skala proyek — penawaran tepat lewat WhatsApp, umumnya dalam hitungan menit.'],
                    ['Apakah mengirim ke luar Jakarta?', 'Ya — seluruh Indonesia dengan pengemasan khusus untuk part rentan.'],
                    ['Bisakah beli grosir untuk proyek?', 'Bisa — kontraktor, building management, dan reseller mendapat harga bertingkat.']];
        }
        seo_set([
            'title'       => $lang === 'en' ? 'About KOMPRESA — Subsidiary of PT Sentra Indoklima | HVAC Sparepart Center Jakarta'
                          : ($lang === 'zh' ? '关于 KOMPRESA — PT Sentra Indoklima 旗下企业 | 雅加达暖通配件中心'
                          : 'Tentang KOMPRESA — Anak Usaha PT Sentra Indoklima | Pusat Sparepart AC Jakarta'),
            'description' => $lang === 'en' ? 'KOMPRESA, subsidiary of PT Sentra Indoklima (SK AHU-028664.AH.01.30.Year 2023, NIB 1804230062249): complete HVAC & compressor spareparts, real stock at Glodok Jakarta, nationwide delivery.'
                          : ($lang === 'zh' ? 'KOMPRESA，PT Sentra Indoklima 旗下企业（批文 AHU-028664.AH.01.30.Tahun 2023，NIB 1804230062249）：空调与压缩机配件齐全，Glodok 雅加达实体现货，全国配送。'
                          : 'KOMPRESA, anak usaha PT Sentra Indoklima (SK AHU-028664.AH.01.30.Tahun 2023, NIB 1804230062249): sparepart AC & kompresor terlengkap, stok riil di Glodok Jakarta, kirim seluruh Indonesia.'),
            'jsonld'      => [
                jsonld_organization(),
                jsonld_breadcrumbs([t('home') => '/']),
                jsonld_faq($faq),
                [
                    '@type'   => 'AboutPage',
                    '@id'     => base_url() . u('/tentang-kami') . '#aboutpage',
                    'name'    => 'Tentang KOMPRESA',
                    'url'     => base_url() . u('/tentang-kami'),
                    'about'   => ['@type' => 'Organization', 'name' => 'KOMPRESA', 'parentOrganization' => ['@type' => 'Corporation', 'name' => 'PT Sentra Indoklima', 'taxID' => 'NIB 1804230062249']],
                    'subjectOf' => ['@type' => 'FAQPage'],
                    'inLanguage' => current_lang(),
                ],
            ],
        ]);
        view('tentang', ['brands' => $brands]);
        break;

    /* Halaman CMS */
    case count($seg) === 2 && $seg[0] === 'halaman' && $seg[1] !== '':
        $pg = page_by_slug(urldecode($seg[1]));
        if (!$pg) {
            not_found_404();
            break;
        }
        seo_set([
            'title'       => tf($pg, 'title'),
            'description' => excerpt_of(tf($pg, 'content'), 160),
            'meta_title'  => $pg['meta_title'],
            'jsonld'      => [jsonld_organization(), jsonld_breadcrumbs([t('home') => '/', tf($pg, 'title') => null])],
        ]);
        view('page', ['pg' => $pg]);
        break;

    /* Kontak */
    /* API autocomplete pencarian (Roadmap #48) */
    case $path === '/api/search':
        header('Content-Type: application/json; charset=UTF-8');
        $res = search_suggest((string)($_GET['q'] ?? ''));
        $out = ['products' => [], 'categories' => []];
        foreach ($res['products'] as $sp) {
            $out['products'][] = [
                'name'  => tf($sp, 'name'),
                'sku'   => (string)$sp['sku'],
                'brand' => (string)($sp['brand_name'] ?: ''),
                'img'   => image_url(product_first_image($sp['images'] ?? null)),
                'url'   => u('/produk/' . $sp['slug']),
            ];
        }
        foreach ($res['categories'] as $sc) {
            $out['categories'][] = ['name' => tf($sc, 'name'), 'url' => u('/kategori/' . $sc['slug'])];
        }
        echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    /* API batch produk untuk wishlist/favorit (Roadmap #43) — bentuk sama dgn /api/search */
    case $path === '/api/produk':
        header('Content-Type: application/json; charset=UTF-8');
        $slugs = array_slice(array_filter(array_map('trim', explode(',', (string)($_GET['slugs'] ?? '')))), 0, 60);
        $out   = ['products' => []];
        foreach ($slugs as $sg) {
            $sp = product_by_slug($sg);
            if ($sp) {
                $out['products'][] = [
                    'slug'  => (string)$sp['slug'],
                    'name'  => tf($sp, 'name'),
                    'sku'   => (string)$sp['sku'],
                    'brand' => (string)($sp['brand_name'] ?: ''),
                    'img'   => image_url(product_first_image($sp['images'] ?? null)),
                ];
            }
        }
        echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    /* Keranjang penawaran → WhatsApp (Roadmap #41) */
    case $path === '/keranjang':
        seo_set([
            'title'       => t('cart_title'),
            'description' => t('cart_desc'),
            'noindex'     => true,
            'jsonld'      => [jsonld_organization()],
        ]);
        view('cart');
        break;

    /* Favorit — wishlist tanpa login, localStorage (Roadmap #43) */
    case $path === '/favorit':
        seo_set([
            'title'       => t('fav_title') . ' — ' . setting('site_name'),
            'description' => t('fav_desc'),
            'noindex'     => true,
            'jsonld'      => [jsonld_organization()],
        ]);
        view('favorit');
        break;

    /* Area layanan pengiriman — 38 provinsi + 514 kab/kota (data wilayah resmi) */
    case $path === '/area-layanan':
        seo_set([
            'title'       => t('area_title') . ' — KOMPRESA',
            'description' => t('area_desc'),
            'alternates'  => seo_alternates($path),
        ]);
        $GLOBALS['__route_path'] = $path;
        view('area');
        break;

    case $path === '/kontak':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ts   = (string)($_POST['form_ts'] ?? '');
            $tsOk = $ts !== '' && $ts === ($_SESSION['contact_form_ts'] ?? '')
                && (time() - (int)$ts) >= 3 && (time() - (int)$ts) <= 21600;
            if (csrf_check() && empty($_POST['website_url']) && $tsOk) {
                if (contact_rate_exceeded()) {
                    $_SESSION['contact_flash'] = ['ok' => false, 'msg' => t('rate_limit_msg')];
                } else {
                    try {
                        $st = db()->prepare('INSERT INTO contact_messages (name, email, phone, subject, message, lang, ip, created_at)
                            VALUES (?,?,?,?,?,?,?,?)');
                        $st->execute([
                            mb_substr(trim((string)($_POST['name'] ?? '')), 0, 140),
                            mb_substr(trim((string)($_POST['email'] ?? '')), 0, 180),
                            mb_substr(trim((string)($_POST['phone'] ?? '')), 0, 38),
                            mb_substr(trim((string)($_POST['subject'] ?? '')), 0, 200),
                            mb_substr(trim((string)($_POST['message'] ?? '')), 0, 3900),
                            $lang,
                            $_SERVER['REMOTE_ADDR'] ?? '-',
                            date('c'),
                        ]);
                        contact_rate_hit();
                        $_SESSION['contact_flash'] = ['ok' => true, 'msg' => t('success_msg')];
                    } catch (Throwable) {
                        $_SESSION['contact_flash'] = ['ok' => false, 'msg' => t('error_msg')];
                    }
                }
            } else {
                /* Honeypot terisi / time-trap kena → buang diam-diam, tampilkan sukses palsu
                   agar bot tidak mencoba ulang (Roadmap #3) */
                $_SESSION['contact_flash'] = ['ok' => true, 'msg' => t('success_msg')];
            }
            header('Location: ' . u('/kontak'));
            exit;
        }
        $_SESSION['contact_form_ts'] = (string)time();
        seo_set([
            'title'       => t('contact_title'),
            'description' => setting('address') . ' — WhatsApp +' . setting('wa_number') . ' ' . t('contact_sub'),
            'jsonld'      => [jsonld_organization()],
        ]);
        view('contact');
        break;

    /* 404 */
    default:
        not_found_404();
}

function not_found_404(): void
{
    http_response_code(404);
    $GLOBALS['__seo'] = ['title' => t('not_found_title'), 'noindex' => true, 'alternates' => []];
    $GLOBALS['__aroute'] = $GLOBALS['__route_path'] ?? '';
    view_stats_hit($GLOBALS['__route_path'] ?? '/', '404');   /* Roadmap #64 */
    seo_log_404(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    view('404');
}
