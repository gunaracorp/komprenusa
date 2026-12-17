<?php
/**
 * KOMPRESA CMS — Schema & Seeding
 * -------------------------------
 * 12 tabel MySQL (utf8mb4, siap 中文) + kompatibel SQLite (mode demo).
 * Kolom konten trilingual: *_id / *_en / *_zh dengan fallback di tf().
 * Seeding dari data/seed/*.json (panenan repo bmp + komprenusa + SSK).
 */

declare(strict_types=1);

function install_schema(): void
{
    $pdo    = db();
    $driver = db_driver();
    $auto   = $driver === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $text   = $driver === 'mysql' ? 'LONGTEXT' : 'TEXT';

    $tables = [
        "settings (`key` VARCHAR(80) PRIMARY KEY, value $text)",

        "seo_404s (id $auto, path VARCHAR(500) NOT NULL, referrer VARCHAR(500), ua VARCHAR(300), hits INT DEFAULT 1, last_at VARCHAR(30))",

        "users (id $auto, name VARCHAR(120) NOT NULL, email VARCHAR(190) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL, role VARCHAR(30) DEFAULT 'admin',
            last_login VARCHAR(30), created_at VARCHAR(30))",

        "categories (id $auto, slug VARCHAR(190) UNIQUE NOT NULL,
            name_id VARCHAR(190), name_en VARCHAR(190), name_zh VARCHAR(190),
            desc_id $text, desc_en $text, desc_zh $text,
            image VARCHAR(255), icon VARCHAR(60), parent_id INT NULL, sort INT DEFAULT 0)",

        "brands (id $auto, slug VARCHAR(190) UNIQUE NOT NULL, name VARCHAR(190) NOT NULL,
            logo VARCHAR(255), origin VARCHAR(80),
            desc_id $text, desc_en $text, desc_zh $text, sort INT DEFAULT 0)",

        "products (id $auto, sku VARCHAR(80), slug VARCHAR(220) UNIQUE NOT NULL,
            brand_id INT NULL, category_id INT NULL,
            name_id VARCHAR(255), name_en VARCHAR(255), name_zh VARCHAR(255),
            short_id VARCHAR(500), short_en VARCHAR(500), short_zh VARCHAR(500),
            desc_id $text, desc_en $text, desc_zh $text,
            specs $text, features_id $text, features_en $text, features_zh $text,
            compatible $text, images $text,
            price INT DEFAULT 0, compare_at INT NULL, stock INT NULL,
            unit VARCHAR(30) DEFAULT 'unit', min_order INT DEFAULT 1,
            badge VARCHAR(60), warranty VARCHAR(120),
            rating REAL NULL, reviews INT DEFAULT 0, sold INT DEFAULT 0,
            featured INT DEFAULT 0, is_new INT DEFAULT 0, published INT DEFAULT 1, views INT DEFAULT 0,
            meta_title VARCHAR(255), meta_description VARCHAR(300),
            created_at VARCHAR(30), updated_at VARCHAR(30))",

        "articles (id $auto, slug VARCHAR(220) UNIQUE NOT NULL,
            title_id VARCHAR(255), title_en VARCHAR(255), title_zh VARCHAR(255),
            excerpt_id VARCHAR(500), excerpt_en VARCHAR(500), excerpt_zh VARCHAR(500),
            content_id $text, content_en $text, content_zh $text,
            cover VARCHAR(255), author VARCHAR(120), tags VARCHAR(255),
            published INT DEFAULT 1, published_at VARCHAR(30), read_time INT DEFAULT 5,
            meta_title VARCHAR(255), meta_description VARCHAR(300),
            views INT DEFAULT 0, created_at VARCHAR(30))",

        "pages (id $auto, slug VARCHAR(190) UNIQUE NOT NULL,
            title_id VARCHAR(255), title_en VARCHAR(255), title_zh VARCHAR(255),
            content_id $text, content_en $text, content_zh $text,
            in_nav INT DEFAULT 0, sort INT DEFAULT 0, published INT DEFAULT 1,
            meta_title VARCHAR(255), meta_description VARCHAR(300),
            created_at VARCHAR(30), updated_at VARCHAR(30))",

        "faqs (id $auto,
            question_id VARCHAR(500), question_en VARCHAR(500), question_zh VARCHAR(500),
            answer_id $text, answer_en $text, answer_zh $text, sort INT DEFAULT 0,
            category_id INT NULL)",

        "testimonials (id $auto, name VARCHAR(120), role VARCHAR(190),
            content_id $text, content_en $text, content_zh $text,
            rating INT DEFAULT 5, approved INT DEFAULT 1)",

        "contact_messages (id $auto, name VARCHAR(150), email VARCHAR(190), phone VARCHAR(40),
            subject VARCHAR(255), message $text, lang VARCHAR(5) DEFAULT 'id',
            ip VARCHAR(60), is_read INT DEFAULT 0, created_at VARCHAR(30))",

        "contact_rate (id $auto, sid VARCHAR(64), ip VARCHAR(60), created_at VARCHAR(30))",

        "redirects (id $auto, from_path VARCHAR(255) UNIQUE, to_path VARCHAR(255),
            type INT DEFAULT 301, active INT DEFAULT 1)",

        "media (id $auto, path VARCHAR(255) UNIQUE, title VARCHAR(190),
            alt VARCHAR(255), size INT DEFAULT 0, mime VARCHAR(80), created_at VARCHAR(30))",

        "audit_log (id $auto, user_id INT NULL, user_name VARCHAR(120),
            action VARCHAR(60), entity VARCHAR(60), entity_id INT NULL,
            detail VARCHAR(500), ip VARCHAR(60), created_at VARCHAR(30))",
    ];

    foreach ($tables as $t) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS $t");
        if ($driver === 'mysql') {
            $name = trim(explode('(', $t)[0]);
            $pdo->exec("ALTER TABLE $name ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }
    }

    // Index performa katalog (siap tumbuh 20.000+ produk)
    foreach ([
        ['products', 'category_id'], ['products', 'brand_id'], ['products', 'published'],
        ['products', 'featured'], ['products', 'price'], ['articles', 'published_at'],
        ['contact_messages', 'is_read'],
    ] as [$tbl, $col]) {
        try {
            $pdo->exec("CREATE INDEX idx_{$tbl}_{$col} ON {$tbl} ({$col})");
        } catch (Throwable) {
        }
    }

    seed_data();

    // Pengaturan default (hanya jika belum ada) — `key` reserved di MySQL
    try {
        $st = $pdo->prepare('INSERT IGNORE INTO settings (`key`, value) VALUES (?, ?)');
        foreach (default_settings() as $k => $v) {
            $st->execute([$k, $v]);
        }
    } catch (PDOException) {
        $st = $pdo->prepare('INSERT OR IGNORE INTO settings (`key`, value) VALUES (?, ?)');
        foreach (default_settings() as $k => $v) {
            $st->execute([$k, $v]);
        }
    }
}

/** Migration ringan — dipanggil setiap request dari bootstrap (DB lama ikut dapat kolom baru) */
function migrate_light(): void
{
    $text = db_driver() === 'mysql' ? 'LONGTEXT' : 'TEXT';
    foreach ([
        ['products', 'features_en', $text],
        ['products', 'features_zh', $text],
        ['products', 'short_en', 'VARCHAR(500)'],
        ['products', 'short_zh', 'VARCHAR(500)'],
        ['products', 'desc_en', $text],
        ['products', 'desc_zh', $text],
        ['articles', 'content_en', $text],
        ['articles', 'content_zh', $text],
        ['pages', 'content_en', $text],
        ['pages', 'content_zh', $text],
        ['faqs', 'question_en', 'VARCHAR(500)'],
        ['faqs', 'question_zh', 'VARCHAR(500)'],
        ['faqs', 'answer_en', $text],
        ['faqs', 'answer_zh', $text],
        ['testimonials', 'content_en', $text],
        ['testimonials', 'content_zh', $text],
    ] as [$tbl, $col, $type]) {
        try {
            db()->exec("ALTER TABLE $tbl ADD COLUMN $col $type");
        } catch (Throwable) {
        }
    }

    /* Deskripsi produk lengkap otomatis (3 bahasa) — mengisi DB lama yang desc-nya masih pendek */
    try {
        $pendek = db()->query("SELECT id, name_id, name_en, name_zh, specs, features_id, features_en, features_zh,
            warranty, min_order, unit FROM products WHERE LENGTH(desc_id) < 500")->fetchAll();
        foreach ($pendek as $r) {
            $sp   = json_decode((string)$r['specs'], true) ?: [];
            $fid  = json_decode((string)$r['features_id'], true) ?: [];
            $fen  = json_decode((string)$r['features_en'], true) ?: [];
            $fzh  = json_decode((string)$r['features_zh'], true) ?: [];
            $top  = [];
            foreach (array_slice($sp, 0, 3, true) as $k => $v) {
                $top[] = str_replace('-', ' ', (string)$k) . ' ' . (string)$v;
            }
            $mo   = (int)$r['min_order'];
            $unit = $r['unit'] ?: 'unit';
            $stU  = db()->prepare('UPDATE products SET desc_id=?, desc_en=?, desc_zh=? WHERE id=?');
            $stU->execute([
                implode('. ', array_merge(
                    [$r['name_id'] . ' tersedia ready stok di KOMPRESA — pusat sparepart AC & kompresor di Harco Glodok, Jakarta Barat, dengan dukungan teknis resmi.'],
                    $top ? ['Spesifikasi utama: ' . implode(', ', $top) . '.'] : [],
                    $fid ? ['Keunggulan: ' . implode(', ', array_slice($fid, 0, 3)) . '.'] : [],
                    ['Stok riil, kirim ke seluruh Indonesia, garansi ' . ($r['warranty'] ?: 'resmi distributor') . '. Minimal pemesanan ' . $mo . ' ' . $unit . '. Harga menyesuaikan spesifikasi & volume — minta penawaran terbaik via WhatsApp KOMPRESA.']
                )),
                implode('. ', array_merge(
                    [$r['name_en'] . ' is ready in stock at KOMPRESA — the AC & compressor sparepart center at Harco Glodok, Jakarta, with official technical support.'],
                    $top ? ['Key specs: ' . implode(', ', $top) . '.'] : [],
                    $fen ? ['Highlights: ' . implode(', ', array_slice($fen, 0, 3)) . '.'] : [],
                    ['Real stock, nationwide delivery, ' . ($r['warranty'] ?: 'official distributor') . ' warranty. Minimum order ' . $mo . ' ' . $unit . '. Pricing depends on specification & volume — request your best quotation via KOMPRESA WhatsApp.']
                )),
                implode('。 ', array_merge(
                    [$r['name_zh'] . ' 在 KOMPRESA 现货供应——雅加达 Harco Glodok 空调与压缩机配件中心，官方技术支持。'],
                    $top ? ['主要规格：' . implode('，', $top) . '。'] : [],
                    $fzh ? ['产品优势：' . implode('，', array_slice($fzh, 0, 3)) . '。'] : [],
                    ['实体库存，全国配送，' . ($r['warranty'] ?: '官方经销') . '保修。起订量 ' . $mo . ' ' . $unit . '。价格依规格与数量而定——通过 KOMPRESA WhatsApp 获取最优惠报价。']
                )),
                $r['id'],
            ]);
        }
    } catch (Throwable) {
    }

    /* Tabel SEO Center untuk DB lama — monitor 404 */
    $autoM = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    try {
        db()->exec("CREATE TABLE IF NOT EXISTS seo_404s (id $autoM, path VARCHAR(500) NOT NULL,
            referrer VARCHAR(500), ua VARCHAR(300), hits INT DEFAULT 1, last_at VARCHAR(30))");
    } catch (Throwable) {
    }

    /* Index tambahan (Roadmap #16) — pesan, urutan produk, dedupe 404 */
    foreach ([
        ['contact_messages', 'created_at'],
        ['products', 'updated_at'],
        ['seo_404s', 'path'],
    ] as [$tbl, $col]) {
        try {
            $pdo2 = db();
            $pdo2->exec("CREATE INDEX idx_{$tbl}_{$col} ON {$tbl} ({$col})");
        } catch (Throwable) {
        }
    }

    /* Tabel rate-limit kontak untuk DB lama (Roadmap #2) */
    try {
        $autoR = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        db()->exec("CREATE TABLE IF NOT EXISTS contact_rate (id $autoR, sid VARCHAR(64), ip VARCHAR(60), created_at VARCHAR(30))");
    } catch (Throwable) {
    }

    /* Kolom FAQ per kategori untuk DB lama (Roadmap #60) */
    try {
        db()->exec('ALTER TABLE faqs ADD COLUMN category_id INT NULL');
    } catch (Throwable) {
    }

    /* Akun editor workflow (Roadmap #55) — dibuat sekali, password default
       editor123 WAJIB diganti super admin di modul Pengguna */
    try {
        if ((int)db()->query("SELECT COUNT(*) n FROM users WHERE role = 'editor'")->fetch()['n'] === 0) {
            $st = db()->prepare("INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?,?,?,?,?)");
            $st->execute(['Editor Info', 'info@kompresa.local', password_hash('editor123', PASSWORD_DEFAULT), 'editor', date('c')]);
            $st->execute(['Editor CS', 'cs@kompresa.local', password_hash('editor123', PASSWORD_DEFAULT), 'editor', date('c')]);
        }
    } catch (Throwable) {
    }
}

function seed_data(): void
{
    $pdo     = db();
    $seedDir = KOMPRESA_ROOT . '/data/seed';
    $now     = date('c');

    $json = fn(string $name): array =>
        is_file("$seedDir/$name.json")
            ? (json_decode((string)file_get_contents("$seedDir/$name.json"), true) ?: [])
            : [];

    /* ---- Kategori ---- */
    $st = $pdo->prepare('INSERT INTO categories (slug, name_id, name_en, name_zh, desc_id, desc_en, desc_zh, image, icon, sort)
        VALUES (?,?,?,?,?,?,?,?,?,?)');
    foreach ($json('categories') as $i => $c) {
        $st->execute([
            $c['slug'],
            $c['name']['id'] ?? '', $c['name']['en'] ?? '', $c['name']['zh'] ?? '',
            $c['desc']['id'] ?? '', $c['desc']['en'] ?? '', $c['desc']['zh'] ?? '',
            $c['image'] ?? '', $c['icon'] ?? 'cube', $i,
        ]);
    }

    /* ---- Merek ---- */
    $st = $pdo->prepare('INSERT INTO brands (slug, name, logo, origin, desc_id, desc_en, desc_zh, sort) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($json('brands') as $i => $b) {
        $st->execute([
            $b['slug'], $b['name'], $b['logo'] ?? '', $b['origin'] ?? '',
            $b['desc']['id'] ?? '', $b['desc']['en'] ?? '', $b['desc']['zh'] ?? '',
            $i,
        ]);
    }

    /* ---- Produk ---- */
    $catId = [];
    foreach ($pdo->query('SELECT id, slug FROM categories') as $r) {
        $catId[$r['slug']] = (int)$r['id'];
    }
    $brandId = [];
    foreach ($pdo->query('SELECT id, slug FROM brands') as $r) {
        $brandId[$r['slug']] = (int)$r['id'];
    }

    $st = $pdo->prepare(
        'INSERT INTO products (sku, slug, brand_id, category_id,
            name_id, name_en, name_zh, short_id, short_en, short_zh, desc_id, desc_en, desc_zh,
            specs, features_id, features_en, features_zh, compatible, images,
            price, compare_at, stock, unit, min_order, badge, warranty,
            rating, reviews, sold, featured, is_new, published,
            meta_title, meta_description, created_at, updated_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
    );
    foreach ($json('products') as $p) {
        $st->execute([
            $p['sku'] ?? '', $p['slug'],
            $brandId[slugify((string)($p['brand'] ?? ''))] ?? null,
            $catId[$p['category'] ?? ''] ?? null,
            $p['name']['id'] ?? '', $p['name']['en'] ?? '', $p['name']['zh'] ?? '',
            mb_substr((string)($p['short']['id'] ?? ''), 0, 480),
            mb_substr((string)($p['short']['en'] ?? ''), 0, 480),
            mb_substr((string)($p['short']['zh'] ?? ''), 0, 480),
            $p['desc']['id'] ?? '', $p['desc']['en'] ?? '', $p['desc']['zh'] ?? '',
            json_encode($p['specs'] ?? [], JSON_UNESCAPED_UNICODE),
            json_encode($p['features']['id'] ?? null, JSON_UNESCAPED_UNICODE),
            json_encode($p['features']['en'] ?? null, JSON_UNESCAPED_UNICODE),
            json_encode($p['features']['zh'] ?? null, JSON_UNESCAPED_UNICODE),
            json_encode($p['compatible'] ?? null, JSON_UNESCAPED_UNICODE),
            json_encode($p['images'] ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            (int)($p['price'] ?? 0),
            !empty($p['compare_at']) ? (int)$p['compare_at'] : null,
            $p['stock'] ?? null,
            $p['unit'] ?? 'unit', (int)($p['min_order'] ?? 1),
            $p['badge'] ?? null, $p['warranty'] ?? null,
            $p['rating'] ?? null, (int)($p['reviews'] ?? 0), (int)($p['sold'] ?? 0),
            (int)($p['featured'] ?? 0), (int)($p['is_new'] ?? 0), 1,
            $p['meta_title'] ?? null, $p['meta_description'] ?? null,
            $now, $now,
        ]);
    }

    /* ---- Artikel ---- */
    $st = $pdo->prepare(
        'INSERT INTO articles (slug, title_id, title_en, title_zh, excerpt_id, excerpt_en, excerpt_zh,
            content_id, content_en, content_zh, cover, author, tags, published, published_at, read_time,
            meta_title, meta_description, created_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
    );
    foreach ($json('articles') as $a) {
        $pub = $a['published_at'] ?? $now;
        if (is_numeric($pub)) {
            $pub = date('c', (int)($pub > 1e12 ? $pub / 1000 : $pub));
        }
        $ts = strtotime((string)$pub) ?: time();
        $st->execute([
            $a['slug'],
            $a['title']['id'] ?? '', $a['title']['en'] ?? '', $a['title']['zh'] ?? '',
            $a['excerpt']['id'] ?? '', $a['excerpt']['en'] ?? '', $a['excerpt']['zh'] ?? '',
            $a['content']['id'] ?? '', $a['content']['en'] ?? '', $a['content']['zh'] ?? '',
            $a['cover'] ?? '', $a['author'] ?? 'Tim KOMPRESA', $a['tags'] ?? '',
            1, $ts, (int)($a['read_time'] ?? 5),
            $a['meta_title'] ?? null, $a['meta_description'] ?? null, $ts,
        ]);
    }

    /* ---- Halaman CMS ---- */
    $st = $pdo->prepare(
        'INSERT INTO pages (slug, title_id, title_en, title_zh, content_id, content_en, content_zh,
            in_nav, sort, published, meta_title, meta_description, created_at, updated_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
    );
    foreach ($json('pages') as $i => $pg) {
        $st->execute([
            $pg['slug'],
            $pg['title']['id'] ?? '', $pg['title']['en'] ?? '', $pg['title']['zh'] ?? '',
            $pg['content']['id'] ?? '', $pg['content']['en'] ?? '', $pg['content']['zh'] ?? '',
            (int)($pg['in_nav'] ?? 0), $i, 1,
            $pg['meta_title'] ?? null, $pg['meta_description'] ?? null,
            $now, $now,
        ]);
    }

    /* ---- FAQ ---- */
    $st = $pdo->prepare('INSERT INTO faqs (question_id, question_en, question_zh, answer_id, answer_en, answer_zh, sort) VALUES (?,?,?,?,?,?,?)');
    foreach ($json('faqs') as $i => $f) {
        $st->execute([
            $f['q']['id'] ?? '', $f['q']['en'] ?? '', $f['q']['zh'] ?? '',
            $f['a']['id'] ?? '', $f['a']['en'] ?? '', $f['a']['zh'] ?? '',
            $i,
        ]);
    }

    /* ---- Testimoni ---- */
    $st = $pdo->prepare('INSERT INTO testimonials (name, role, content_id, content_en, content_zh, rating, approved) VALUES (?,?,?,?,?,?,1)');
    foreach ($json('testimonials') as $tt) {
        $st->execute([
            $tt['name'], $tt['role'] ?? '',
            $tt['content']['id'] ?? '', $tt['content']['en'] ?? '', $tt['content']['zh'] ?? '',
            (int)($tt['rating'] ?? 5),
        ]);
    }
}
