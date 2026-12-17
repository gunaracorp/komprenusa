<?php
/**
 * KOMPRESA CMS — Models (query layer)
 * -----------------------------------
 * Semua akses data storefront: katalog + filter facet, produk,
 * artikel, halaman, FAQ, testimoni, statistik dashboard.
 * PDO prepared statement di semua query (anti SQL injection).
 */

declare(strict_types=1);

/* ================= Katalog ================= */

/**
 * Query katalog dengan filter + pagination.
 * return: ['items'=>rows, 'total'=>int, 'pages'=>int, 'page'=>int]
 */
function catalog_query(array $f = [], int $perPage = 12): array
{
    $where  = ['p.published = 1'];
    $params = [];

    if (!empty($f['q'])) {
        $q = trim((string)$f['q']);
        $where[] = '(p.name_id LIKE ? OR p.name_en LIKE ? OR p.name_zh LIKE ? OR p.sku LIKE ? OR p.desc_id LIKE ?)';
        $like = "%{$q}%";
        array_push($params, $like, $like, $like, $like, $like);
    }
    if (!empty($f['kategori'])) {
        $where[]  = 'c.slug = ?';
        $params[] = (string)$f['kategori'];
    }
    if (!empty($f['merek'])) {
        $where[]  = 'b.slug = ?';
        $params[] = (string)$f['merek'];
    }
    if (!empty($f['badge'])) {
        $where[]  = 'p.badge = ?';
        $params[] = (string)$f['badge'];
    }

    $whereSql = implode(' AND ', $where);
    $base = 'FROM products p
        LEFT JOIN brands b ON b.id = p.brand_id
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE ' . $whereSql;

    $st = db()->prepare("SELECT COUNT(*) AS n {$base}");
    $st->execute($params);
    $total = (int)($st->fetch()['n'] ?? 0);

    $pages = max(1, (int)ceil($total / $perPage));
    $page  = min(max(1, (int)($f['page'] ?? 1)), $pages);
    $off   = ($page - 1) * $perPage;

    $order = match ($f['sort'] ?? 'terbaru') {
        'terlaris'  => 'p.sold DESC, p.views DESC, p.id DESC',
        'nama'      => 'p.name_id ASC',
        default     => 'p.featured DESC, p.id DESC',
    };

    $st = db()->prepare("SELECT p.*, b.name AS brand_name, b.slug AS brand_slug, b.logo AS brand_logo,
        c.slug AS category_slug, c.name_id AS category_name_id, c.name_en AS category_name_en, c.name_zh AS category_name_zh
        {$base} ORDER BY {$order} LIMIT {$perPage} OFFSET {$off}");
    $st->execute($params);

    return [
        'items' => $st->fetchAll(),
        'total' => $total,
        'pages' => $pages,
        'page'  => $page,
    ];
}

function product_by_slug(string $slug): ?array
{
    $st = db()->prepare(
        'SELECT p.*, b.name AS brand_name, b.slug AS brand_slug, b.logo AS brand_logo, b.origin AS brand_origin,
            c.slug AS category_slug, c.name_id AS category_name_id, c.name_en AS category_name_en, c.name_zh AS category_name_zh
        FROM products p
        LEFT JOIN brands b ON b.id = p.brand_id
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.slug = ? AND p.published = 1 LIMIT 1'
    );
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

function product_related(array $p, int $limit = 4): array
{
    $st = db()->prepare(
        'SELECT p.*, b.slug AS brand_slug, b.name AS brand_name, b.logo AS brand_logo, c.slug AS category_slug
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.published = 1 AND p.id != ? AND (p.category_id = ? OR p.brand_id = ?)
        ORDER BY p.featured DESC, p.sold DESC LIMIT ' . $limit
    );
    $st->execute([(int)$p['id'], $p['category_id'], $p['brand_id']]);
    return $st->fetchAll();
}

function bump_views(string $table, int $id): void
{
    try {
        db()->prepare("UPDATE {$table} SET views = views + 1 WHERE id = ?")->execute([$id]);
    } catch (Throwable) {
    }
}

/* ================= Home ================= */

function home_featured(int $limit = 8): array
{
    return db()->query(
        "SELECT p.*, b.slug AS brand_slug, b.name AS brand_name, b.logo AS brand_logo, c.slug AS category_slug
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.published = 1 AND p.featured = 1 ORDER BY p.featured DESC, p.id ASC LIMIT {$limit}"
    )->fetchAll();
}

function home_newest(int $limit = 8): array
{
    return db()->query(
        "SELECT p.*, b.slug AS brand_slug, b.name AS brand_name, b.logo AS brand_logo, c.slug AS category_slug
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.published = 1 ORDER BY p.id DESC LIMIT {$limit}"
    )->fetchAll();
}

function home_bestsellers(int $limit = 4): array
{
    return db()->query(
        "SELECT p.*, b.slug AS brand_slug, b.name AS brand_name, b.logo AS brand_logo, c.slug AS category_slug
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.published = 1 ORDER BY p.sold DESC, p.rating DESC LIMIT {$limit}"
    )->fetchAll();
}

function home_deals(int $limit = 4): array
{
    return db()->query(
        "SELECT p.*, b.slug AS brand_slug, b.name AS brand_name, b.logo AS brand_logo, c.slug AS category_slug
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.published = 1 AND p.compare_at > p.price AND p.price > 0
        ORDER BY (p.compare_at - p.price) DESC LIMIT {$limit}"
    )->fetchAll();
}

function all_categories(): array
{
    return db()->query(
        "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.published = 1) AS product_count
        FROM categories c ORDER BY c.sort ASC"
    )->fetchAll();
}

function all_brands(): array
{
    return db()->query(
        "SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id AND p.published = 1) AS product_count
        FROM brands b ORDER BY b.sort ASC"
    )->fetchAll();
}

function category_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

function brand_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM brands WHERE slug = ? LIMIT 1');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

/* ================= Artikel & halaman ================= */

function articles_list(int $page = 1, int $perPage = 9, ?string $tag = null): array
{
    $where  = 'published = 1';
    $params = [];
    if ($tag) {
        $where .= ' AND tags LIKE ?';
        $params[] = "%{$tag}%";
    }
    $st = db()->prepare("SELECT COUNT(*) AS n FROM articles WHERE {$where}");
    $st->execute($params);
    $total = (int)($st->fetch()['n'] ?? 0);
    $pages = max(1, (int)ceil($total / $perPage));
    $page  = min(max(1, $page), $pages);
    $off   = ($page - 1) * $perPage;

    $st = db()->prepare("SELECT * FROM articles WHERE {$where} ORDER BY published_at DESC LIMIT {$perPage} OFFSET {$off}");
    $st->execute($params);
    return [
        'items' => $st->fetchAll(),
        'total' => $total,
        'pages' => $pages,
        'page'  => $page,
    ];
}

function article_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM articles WHERE slug = ? AND published = 1 LIMIT 1');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

function article_related(array $a, int $limit = 3): array
{
    $st = db()->prepare('SELECT * FROM articles WHERE published = 1 AND id != ? ORDER BY published_at DESC LIMIT ' . $limit);
    $st->execute([$a['id']]);
    return $st->fetchAll();
}

function article_tags(): array
{
    $rows = db()->query('SELECT tags FROM articles WHERE published = 1 AND tags != ""')->fetchAll();
    $out  = [];
    foreach ($rows as $r) {
        foreach (explode(',', (string)$r['tags']) as $tg) {
            $tg = trim($tg);
            if ($tg !== '') {
                $out[$tg] = ($out[$tg] ?? 0) + 1;
            }
        }
    }
    arsort($out);
    return array_slice($out, 0, 12, true);
}

function page_by_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM pages WHERE slug = ? AND published = 1 LIMIT 1');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

function nav_pages(): array
{
    return db()->query('SELECT slug, title_id, title_en, title_zh, sort FROM pages WHERE published = 1 AND in_nav = 1 ORDER BY sort ASC')->fetchAll();
}

/* ================= FAQ & testimoni ================= */

function all_faqs(): array
{
    return db()->query('SELECT * FROM faqs ORDER BY sort ASC')->fetchAll();
}

function approved_testimonials(int $limit = 9): array
{
    return db()->query('SELECT * FROM testimonials WHERE approved = 1 ORDER BY rating DESC, id DESC LIMIT ' . $limit)->fetchAll();
}

/* ================= Katalog side data ================= */

function catalog_counts(): array
{
    $r = db()->query('SELECT COUNT(*) AS n FROM products WHERE published = 1')->fetch();
    $b = db()->query('SELECT COUNT(*) AS n FROM brands')->fetch();
    $c = db()->query('SELECT COUNT(*) AS n FROM categories')->fetch();
    $a = db()->query('SELECT COUNT(*) AS n FROM articles WHERE published = 1')->fetch();
    return [
        'products'   => (int)$r['n'],
        'brands'     => (int)$b['n'],
        'categories' => (int)$c['n'],
        'articles'   => (int)$a['n'],
    ];
}

/* ================= Redirect manager ================= */

function redirect_lookup(string $path): ?array
{
    $st = db()->prepare('SELECT * FROM redirects WHERE from_path = ? AND active = 1 LIMIT 1');
    $st->execute([$path]);
    $row = $st->fetch();
    return $row ?: null;
}

/* ================= Admin dashboard ================= */

function admin_stats(): array
{
    $q = fn(string $sql) => db()->query($sql)->fetch();
    return [
        'products'    => (int)($q('SELECT COUNT(*) AS n FROM products')['n'] ?? 0),
        'published'   => (int)($q('SELECT COUNT(*) AS n FROM products WHERE published = 1')['n'] ?? 0),
        'articles'    => (int)($q('SELECT COUNT(*) AS n FROM articles')['n'] ?? 0),
        'pages'       => (int)($q('SELECT COUNT(*) AS n FROM pages')['n'] ?? 0),
        'messages'    => (int)($q('SELECT COUNT(*) AS n FROM contact_messages')['n'] ?? 0),
        'unread'      => (int)($q('SELECT COUNT(*) AS n FROM contact_messages WHERE is_read = 0')['n'] ?? 0),
        'brands'      => (int)($q('SELECT COUNT(*) AS n FROM brands')['n'] ?? 0),
        'categories'  => (int)($q('SELECT COUNT(*) AS n FROM categories')['n'] ?? 0),
        'total_views' => (int)($q('SELECT COALESCE(SUM(views),0) AS n FROM products')['n'] ?? 0),
        'top_products'=> db()->query('SELECT id, name_id, views, sold FROM products ORDER BY views DESC LIMIT 5')->fetchAll(),
        'recent_msgs' => db()->query('SELECT id, name, subject, is_read, created_at FROM contact_messages ORDER BY id DESC LIMIT 5')->fetchAll(),
    ];
}

/* ================= Autocomplete pencarian (Roadmap #48) ================= */

/** Saran pencarian untuk /api/search: 8 produk + 3 kategori */
function search_suggest(string $q): array
{
    $q = trim($q);
    if (mb_strlen($q) < 2) {
        return ['products' => [], 'categories' => []];
    }
    $like = '%' . $q . '%';
    $st = db()->prepare("SELECT p.sku, p.slug, p.images, p.name_id, p.name_en, p.name_zh, b.name AS brand_name
        FROM products p LEFT JOIN brands b ON b.id = p.brand_id
        WHERE p.published = 1 AND (p.name_id LIKE ? OR p.name_en LIKE ? OR p.name_zh LIKE ? OR p.sku LIKE ?)
        ORDER BY p.featured DESC, p.sold DESC, p.id DESC LIMIT 8");
    $st->execute([$like, $like, $like, $like]);
    $products = $st->fetchAll();

    $st = db()->prepare("SELECT slug, name_id, name_en, name_zh FROM categories
        WHERE name_id LIKE ? OR name_en LIKE ? OR name_zh LIKE ? ORDER BY sort ASC LIMIT 3");
    $st->execute([$like, $like, $like]);
    $cats = $st->fetchAll();

    return ['products' => $products, 'categories' => $cats];
}

/* ================= FAQ per kategori (Roadmap #60) ================= */

/** FAQ untuk landing kategori: FAQ terikat kategori itu + FAQ global */
function faqs_for_category(int $categoryId): array
{
    try {
        $st = db()->prepare('SELECT * FROM faqs WHERE category_id IS NULL OR category_id = ? ORDER BY sort ASC, id ASC');
        $st->execute([$categoryId]);
        return $st->fetchAll();
    } catch (Throwable) {
        return [];
    }
}
