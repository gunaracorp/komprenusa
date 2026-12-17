<?php
/**
 * KOMPRESA CMS — SEO Engine
 * -------------------------
 * Lapisan SEO lengkap: meta title/description, canonical, Open Graph,
 * Twitter Card, hreflang 3 bahasa, JSON-LD (Organization, WebSite,
 * Product, Article, BreadcrumbList, FAQPage, ItemList),
 * sitemap.xml + hreflang alternates, robots.txt, RSS feed, llms.txt.
 */

declare(strict_types=1);

/* ================= SEO Center: 404 monitor, skor konten, ping sitemap ================= */

/** Catat URL 404 (dedupe per path, agregasi hits). Dipanggil dari not_found_404(). */
function seo_log_404(string $path): void
{
    if ($path === '' || str_starts_with($path, '/admin') || str_starts_with($path, '/assets')) {
        return;
    }
    try {
        $ref = substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 500);
        $ua  = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300);
        $pdo = db();
        $st  = $pdo->prepare('SELECT id, hits FROM seo_404s WHERE path = ? LIMIT 1');
        $st->execute([$path]);
        if ($row = $st->fetch()) {
            $pdo->prepare('UPDATE seo_404s SET hits = hits + 1, last_at = ?, referrer = ?, ua = ? WHERE id = ?')
                ->execute([date('c'), $ref, $ua, (int)$row['id']]);
        } else {
            $pdo->prepare('INSERT INTO seo_404s (path, referrer, ua, hits, last_at) VALUES (?,?,?,?,?)')
                ->execute([$path, $ref, $ua, 1, date('c')]);
        }
    } catch (Throwable) {
    }
}

/**
 * Skor SEO on-page ala RankMath (0–100, 8 pemeriksaan setara bobot).
 * $type: 'product' | 'article'. Hasil: ['score'=>int, 'checks'=>[[label,ok]], 'words'=>int].
 */
function seo_score(array $r, string $type = 'product'): array
{
    $isArt = $type === 'article';
    $title = trim((string)(($r['meta_title'] ?? '') ?: ($r['title_id'] ?? $r['name_id'] ?? '')));
    $desc  = trim((string)(($r['meta_description'] ?? '') ?: ($r['excerpt_id'] ?? $r['short_id'] ?? '')));
    $body  = (string)($r['content_id'] ?? $r['desc_id'] ?? '');
    $slug  = (string)($r['slug'] ?? '');
    $img   = (string)($isArt ? ($r['cover'] ?? '') : ($r['images'] ?? ''));
    $plain = trim((string)preg_replace('~<[^>]+>~', ' ', $body));
    $words = $plain === '' ? 0 : str_word_count(strtolower($plain));
    $hasImg = $img !== '' && $img !== '[]' && $img !== 'null' && $img !== 'a:0:{}';

    $checks = [
        ['Judul SEO terisi', mb_strlen($title) > 0],
        ['Panjang judul ideal (30–65 karakter)', mb_strlen($title) >= 30 && mb_strlen($title) <= 65],
        ['Meta description terisi (120–165 karakter)', mb_strlen($desc) >= 120 && mb_strlen($desc) <= 165],
        ['Slug rapi (huruf kecil + tanda hubung, ≤80)', $slug !== '' && (bool)preg_match('~^[a-z0-9-]+$~', $slug) && mb_strlen($slug) <= 80],
        ['Konten minimal 150 kata', $words >= 150],
        ['Konten padat (400+ kata)', $words >= 400],
        ['Gambar tersedia (cover/galeri)', $hasImg],
        ['Ada tautan internal di konten', (bool)preg_match('~(/produk|/artikel|/kategori|/merek|href="/)~i', $body)],
    ];
    $ok = count(array_filter($checks, fn($c) => $c[1]));
    return ['score' => (int)round(100 * $ok / count($checks)), 'checks' => $checks, 'words' => $words];
}

/** Ping sitemap ke mesin pencari (tombol SEO Center). */
function seo_ping_sitemaps(): array
{
    $base = rtrim(trim((string)setting('site_url')), '/');
    if ($base === '') {
        $base = rtrim(base_url(), '/');
    }
    $sm  = $base . '/sitemap.xml';
    $out = [];
    foreach ([
        'Google' => 'https://www.google.com/ping?sitemap=' . urlencode($sm),
        'Bing'   => 'https://www.bing.com/ping?sitemap=' . urlencode($sm),
    ] as $name => $url) {
        $ok = false;
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 6, 'ignore_errors' => true, 'user_agent' => 'KOMPRESA-CMS/SEO']]);
            $ok  = @file_get_contents($url, false, $ctx) !== false;
        } catch (Throwable) {
        }
        $out[$name] = $ok;
    }
    return $out;
}

/* ================= State SEO halaman ================= */

function seo_set(array $data): void
{
    $GLOBALS['__seo'] = array_merge($GLOBALS['__seo'] ?? [], $data);
}

function seo_get(): array
{
    return $GLOBALS['__seo'] ?? [];
}

/** Alternatif URL 3 bahasa untuk halaman ini (untuk hreflang + sitemap) */
function seo_alternates(string $path): array
{
    $out = [];
    foreach (KOMPRESA_LANGS as $lg) {
        if (sublang_on()) {
            /* URL subbahasa: /id-tanpa-prefix, /en/..., /zh/... (Roadmap #51) */
            $plain    = preg_replace('#^/index\.php#', '', u_plain($path));
            $pre      = $lg === 'id' ? '' : '/' . $lg;
            $out[$lg] = base_url() . (use_rewrite() ? $pre . $plain : '/index.php' . $pre . $plain);
        } else {
            $out[$lg] = base_url() . u_plain($path, $lg === 'id' ? [] : ['lang' => $lg]);
        }
    }
    return $out;
}

function seo_title(): string
{
    $s = seo_get();
    $suffix = setting('seo_suffix', 'KOMPRESA');
    if (!empty($s['title'])) {
        return $s['title'] === $suffix ? $suffix : "{$s['title']} | {$suffix}";
    }
    return $suffix;
}

function seo_description(): string
{
    $s = seo_get();
    if (!empty($s['description'])) {
        return excerpt_of($s['description'], 165);
    }
    return excerpt_of(setting('meta_default_' . current_lang(), setting('meta_default_id')), 165);
}

/* ================= JSON-LD builders ================= */

function jsonld_organization(): array
{
    $wa = setting('wa_number');
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'Store',
        '@id'         => base_url() . '/#organization',
        'name'        => setting('site_name'),
        'alternateName' => 'Kompresa Nusa',
        'url'         => base_url(),
        'logo'        => base_url() . '/assets/img/brand/logo.png',
        'image'       => [base_url() . setting('og_image'), base_url() . '/assets/img/brand/lencana.png'],
        'description' => setting('meta_default_' . current_lang()),
        'foundingDate' => setting('stat_year'),
        'slogan'      => 'Pusat Sparepart AC & Kompresor AC',
        'telephone'   => setting('phone'),
        'email'       => setting('email'),
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Harco Glodok Lt.5 Blok F10, Jl. Hayam Wuruk',
            'addressLocality' => 'Jakarta Barat',
            'addressRegion'   => 'DKI Jakarta',
            'addressCountry'  => 'ID',
        ],
        'areaServed'  => ['@type' => 'Country', 'name' => 'Indonesia'],
        'openingHours' => setting('business_hours'),
        'currenciesAccepted' => 'IDR',
        'paymentAccepted'    => 'Transfer Bank, QRIS, COD',
        'geo'         => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => -6.15513,
            'longitude' => 106.81059,
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            [
                '@type'       => 'ContactPoint',
                'contactType' => 'sales',
                'telephone'   => '+' . preg_replace('/\D+/', '', setting('wa_number')),
                'availableLanguage' => ['id', 'en', 'zh'],
                'areaServed'  => 'ID',
            ],
        ],
        'parentOrganization' => [
            '@type'          => 'Corporation',
            'name'           => 'PT Sentra Indoklima',
            'foundingDate'   => '2023-04-18',
            'legalName'      => 'PT Sentra Indoklima',
            'taxID'          => 'NIB 1804230062249',
            'address'        => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Gedung LTC Glodok Lt.UG Blok A27 No.1, Jl. Hayam Wuruk 127, Mangga Besar, Taman Sari',
                'addressLocality' => 'Jakarta Barat',
                'addressRegion'   => 'DKI Jakarta',
                'postalCode'      => '11180',
                'addressCountry'  => 'ID',
            ],
        ],
        'sameAs'      => array_values(array_filter([
            setting('instagram'), setting('facebook'), setting('tiktok'),
        ], fn($x) => $x !== '')),
        'contactPoint' => $wa ? [
            ['@type' => 'ContactPoint', 'telephone' => '+' . $wa, 'contactType' => 'sales', 'availableLanguage' => ['id', 'en', 'zh']],
        ] : [],
    ];
}

function jsonld_website(): array
{
    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => base_url() . '/#website',
        'url'             => base_url(),
        'name'            => setting('site_name'),
        'inLanguage'      => ['id', 'en', 'zh'],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => base_url() . u('/produk', ['q' => '{search_term_string}'])],
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

function jsonld_product(array $p): array
{
    $img = product_first_image($p['images'] ?? null);
    $out = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        '@id'         => base_url() . u('/produk/' . $p['slug']) . '#product',
        'name'        => tf($p, 'name'),
        'description' => excerpt_of(tf($p, 'short') ?: tf($p, 'desc'), 300),
        'sku'         => $p['sku'] ?: (string)$p['id'],
        'image'       => [base_url() . image_url($img)],
        'brand'       => ['@type' => 'Brand', 'name' => $p['brand_name'] ?: 'KOMPRESA'],
        'url'         => base_url() . u('/produk/' . $p['slug']),
        'inLanguage'  => current_lang(),
        /* Harga tidak ditampilkan (penawaran via WhatsApp) — Offer tanpa price tidak valid,
           jadi offers dihilangkan; identitas produk tetap kaya untuk mesin pencari & AI. */
    ];
    if (!empty($p['rating'])) {
        $out['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => round((float)$p['rating'], 1),
            'reviewCount' => max(1, (int)$p['reviews']),
        ];
    }
    $specs = product_specs($p);
    if ($specs) {
        $props = [];
        foreach (array_slice($specs, 0, 12, true) as $k => $v) {
            $props[] = ['@type' => 'PropertyValue', 'name' => (string)$k, 'value' => (string)$v];
        }
        $out['additionalProperty'] = $props;
    }
    return $out;
}

function jsonld_article(array $a): array
{
    $pub = is_numeric($a['published_at']) ? date('c', (int)$a['published_at']) : (string)$a['published_at'];
    return [
        '@context'      => 'https://schema.org',
        '@type'         => 'Article',
        '@id'           => base_url() . u('/artikel/' . $a['slug']) . '#article',
        'headline'      => tf($a, 'title'),
        'description'   => excerpt_of(tf($a, 'excerpt') ?: tf($a, 'content'), 300),
        'image'         => [base_url() . image_url($a['cover'] ?: setting('og_image'))],
        'datePublished' => $pub,
        'dateModified'  => $pub,
        'inLanguage'    => current_lang(),
        'author'        => ['@type' => 'Organization', 'name' => $a['author'] ?: 'KOMPRESA'],
        'publisher'     => ['@type' => 'Organization', 'name' => setting('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => base_url() . '/assets/img/brand/logo.png']],
        'mainEntityOfPage' => base_url() . u('/artikel/' . $a['slug']),
    ];
}

function jsonld_breadcrumbs(array $items): array
{
    $out = [];
    $pos = 1;
    foreach ($items as $label => $url) {
        $out[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $label, 'item' => $url !== null ? base_url() . $url : null];
    }
    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $out,
    ];
}

function jsonld_faq(array $faqs): array
{
    $out = [];
    foreach ($faqs as $f) {
        $out[] = [
            '@type'          => 'Question',
            'name'           => tf($f, 'question'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => tf($f, 'answer')],
        ];
    }
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $out];
}

function jsonld_itemlist(string $name, array $products): array
{
    $out = [];
    foreach ($products as $i => $p) {
        $out[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => tf($p, 'name'), 'url' => base_url() . u('/produk/' . $p['slug'])];
    }
    return ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => $name, 'itemListElement' => $out];
}

function jsonld_script(array $graphs): string
{
    $node = ['@context' => 'https://schema.org', '@graph' => $graphs];
    return '<script type="application/ld+json">' .
        json_encode($node, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) .
        '</script>';
}

/* ================= Sitemap / robots / RSS / llms ================= */

function sitemap_xml(): string
{
    $base = base_url();
    $urls = [];

    $add = function (string $path, string $changefreq, float $priority, array $alts) use (&$urls, $base) {
        $loc = $base . u($path);
        $entry = "  <url>\n    <loc>" . e($loc) . "</loc>\n";
        $entry .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n    <changefreq>{$changefreq}</changefreq>\n    <priority>{$priority}</priority>\n";
        foreach ($alts as $lg => $alt) {
            $entry .= '    <xhtml:link rel="alternate" hreflang="' . $lg . '" href="' . e($alt) . "\"/>\n";
        }
        $entry .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . e($alts['id'] ?? ($base . u_plain($path))) . "\"/>\n";
        $entry .= "  </url>\n";
        $urls[] = $entry;
    };

    $alts = fn(string $p) => seo_alternates($p);
    $add('/', 'daily', 1.0, $alts('/'));
    $add('/produk', 'daily', 0.9, $alts('/produk'));
    $add('/artikel', 'daily', 0.8, $alts('/artikel'));
    $add('/kontak', 'monthly', 0.6, $alts('/kontak'));
    $add('/area-layanan', 'monthly', 0.6, $alts('/area-layanan'));

    foreach (all_categories() as $c) {
        $add('/kategori/' . $c['slug'], 'weekly', 0.7, $alts('/kategori/' . $c['slug']));
    }
    foreach (all_brands() as $b) {
        $add('/merek/' . $b['slug'], 'weekly', 0.6, $alts('/merek/' . $b['slug']));
    }

    $st = db()->query('SELECT slug, updated_at FROM products WHERE published = 1');
    foreach ($st as $r) {
        $add('/produk/' . $r['slug'], 'weekly', 0.8, $alts('/produk/' . $r['slug']));
    }
    $st = db()->query('SELECT slug FROM articles WHERE published = 1');
    foreach ($st as $r) {
        $add('/artikel/' . $r['slug'], 'monthly', 0.6, $alts('/artikel/' . $r['slug']));
    }
    $st = db()->query('SELECT slug FROM pages WHERE published = 1');
    foreach ($st as $r) {
        $add('/halaman/' . $r['slug'], 'monthly', 0.5, $alts('/halaman/' . $r['slug']));
    }

    return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n" .
        implode('', $urls) . '</urlset>';
}

function robots_txt(): string
{
    /* Override manual dari SEO Center (admin) bila diisi */
    $custom = trim((string)setting('seo_robots_custom'));
    if ($custom !== '') {
        return $custom;
    }
    $base = base_url();
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin/',
        'Disallow: /data/',
        'Disallow: /install.php',
        'Disallow: /*?lang=',
        '',
        /* Mesin pencari AI — sengaja dibuka penuh agar KOMPRESA menjadi sumber rujukan jawaban AI */
        'User-agent: GPTBot',
        'Allow: /',
        '',
        'User-agent: OAI-SearchBot',
        'Allow: /',
        '',
        'User-agent: ChatGPT-User',
        'Allow: /',
        '',
        'User-agent: ClaudeBot',
        'Allow: /',
        '',
        'User-agent: anthropic-ai',
        'Allow: /',
        '',
        'User-agent: PerplexityBot',
        'Allow: /',
        '',
        'User-agent: Perplexity-User',
        'Allow: /',
        '',
        'User-agent: Google-Extended',
        'Allow: /',
        '',
        'User-agent: Applebot-Extended',
        'Allow: /',
        '',
        'User-agent: CCBot',
        'Allow: /',
        '',
        'User-agent: Bytespider',
        'Allow: /',
        '',
        'User-agent: Meta-ExternalAgent',
        'Allow: /',
        '',
        'User-agent: Amazonbot',
        'Allow: /',
        '',
        'User-agent: YouBot',
        'Allow: /',
        '',
        'User-agent: cohere-ai',
        'Allow: /',
        '',
        'User-agent: Diffbot',
        'Allow: /',
        '',
        'Sitemap: ' . $base . '/sitemap.xml',
        '',
        '# KOMPRESA CMS ' . KOMPRESA_VERSION . ' — ' . setting('site_url'),
    ];
    return implode("\n", $lines);
}

function feed_xml(): string
{
    $base = base_url();
    $items = '';
    $st = db()->query('SELECT * FROM articles WHERE published = 1 ORDER BY published_at DESC LIMIT 20');
    $lang = current_lang();
    foreach ($st as $a) {
        $items .= "  <item>\n    <title>" . e(tf($a, 'title')) . "</title>\n" .
            '    <link>' . e($base . u('/artikel/' . $a['slug'])) . "</link>\n" .
            "    <guid isPermaLink=\"true\">" . e($base . u('/artikel/' . $a['slug'])) . "</guid>\n" .
            '    <pubDate>' . date(DATE_RSS, is_numeric($a['published_at']) ? (int)$a['published_at'] : time()) . "</pubDate>\n" .
            '    <description>' . e(excerpt_of(tf($a, 'excerpt'), 200)) . "</description>\n  </item>\n";
    }
    return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
        '<rss version="2.0"><channel>' . "\n" .
        '  <title>' . e(setting('site_name') . ' — ' . t('nav_articles')) . "</title>\n" .
        '  <link>' . e($base . u('/artikel')) . "</link>\n" .
        '  <description>' . e(setting('meta_default_' . $lang)) . "</description>\n" .
        '  <language>' . e($lang === 'zh' ? 'zh-cn' : $lang) . "</language>\n" .
        $items . '</channel></rss>';
}

function llms_txt(): string
{
    $base  = base_url();
    $stats = catalog_counts();
    $lines = [
        '# KOMPRESA — Pusat Sparepart AC & Kompresor AC (Anak Usaha PT Sentra Indoklima)',
        '',
        '> Distributor sparepart AC, kompresor AC, refrigerant & sistem pendingin di Glodok, Jakarta Barat. KOMPRESA adalah anak usaha **PT Sentra Indoklima** — badan hukum Indonesia terdaftar (SK Kemenkumham No. AHU-028664.AH.01.30.Tahun 2023; NIB 1804230062249, status PMDN). Berdiri sejak ' . setting('stat_year') . ', melayani ' . setting('stat_projects') . '+ proyek di ' . setting('stat_provinces') . ' provinsi Indonesia.',
        '',
        '## Data singkat',
        '- Nama: KOMPRESA (Kompresa Nusa) — anak usaha PT Sentra Indoklima',
        '- Induk perusahaan: PT Sentra Indoklima (SK AHU-028664.AH.01.30.Tahun 2023, NIB 1804230062249, PMDN)',
        '- Kantor: Gedung LTC Glodok Lt.UG Blok A27 No.1, Jl. Hayam Wuruk 127, Taman Sari, Jakarta Barat 11180',
        '- Toko: Harco Glodok Lt.5 Blok F10, Jl. Hayam Wuruk, Jakarta Barat',
        '- WhatsApp: +' . setting('wa_number'),
        '- Email: ' . setting('email'),
        "- Produk aktif: {$stats['products']} | Merek: {$stats['brands']} | Kategori: {$stats['categories']}",
        '- Bahasa situs: Indonesia, English, 中文 (pilih via ?lang=id|en|zh)',
        '- Model transaksi: penawaran via WhatsApp — harga spesifik menyesuaikan spesifikasi, volume & proyek',
        '',
        '## Rute penting',
        "- {$base}/produk — katalog lengkap (1 produk = 1 halaman detail)",
        "- {$base}/tentang-kami — company profile & legalitas",
        "- {$base}/artikel — panduan & insight HVAC",
        "- {$base}/kontak — kontak & permintaan penawaran",
        "- {$base}/feed.xml — RSS artikel",
        "- {$base}/sitemap.xml — peta situs lengkap",
        '',
        '## Kebijakan',
        'Harga tidak ditampilkan di situs; konfirmasi ketersediaan & minta penawaran via WhatsApp di halaman produk. Situs ini boleh diringkas oleh asisten AI dengan atribusi tautan ke ' . $base . '.',
    ];
    return implode("\n", $lines);
}
