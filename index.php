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
        'database' => $dbOk ? 'ok' : 'error',
        'php'      => PHP_VERSION,
        'time'     => date('c'),
    ]);
    exit;
}
if ($path === '/feed.xml' || $path === '/rss.xml') {
    header('Content-Type: application/rss+xml; charset=UTF-8');
    echo feed_xml();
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
$lang = current_lang();

seo_set([
    'alternates' => seo_alternates($path),
]);

switch (true) {

    /* Home */
    case $path === '/':
        $stats       = catalog_counts();
        $cats        = all_categories();
        $featured    = home_featured(8);
        $newest      = home_newest(4);
        $deals       = home_deals(4);
        $bestsellers = home_bestsellers(4);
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
        seo_set([
            'title'       => tf($cat, 'name') . ' — ' . t('catalog_title'),
            'description' => excerpt_of(tf($cat, 'desc') ?: t('catalog_title') . ' ' . tf($cat, 'name') . ' di KOMPRESA. Garansi resmi, kirim se-Indonesia.', 160),
            'jsonld'      => [
                jsonld_organization(),
                jsonld_breadcrumbs([t('home') => '/', t('nav_products') => '/produk', tf($cat, 'name') => null]),
                jsonld_itemlist(tf($cat, 'name'), $result['items']),
            ],
        ]);
        view('catalog', array_merge(['f' => $f, 'cat' => $cat], $result, ['cats' => all_categories(), 'brands' => $brands]));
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
    case $path === '/kontak':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (csrf_check() && empty($_POST['website_url'])) {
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
                    $_SESSION['contact_flash'] = ['ok' => true, 'msg' => t('success_msg')];
                } catch (Throwable) {
                    $_SESSION['contact_flash'] = ['ok' => false, 'msg' => t('error_msg')];
                }
            } else {
                $_SESSION['contact_flash'] = ['ok' => false, 'msg' => t('error_msg')];
            }
            header('Location: ' . u('/kontak'));
            exit;
        }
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
    seo_log_404(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    view('404');
}
