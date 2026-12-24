<?php
/**
 * KOMPRESA CMS — Migration System Formal (Roadmap #80)
 * ----------------------------------------------------
 * Migrasi skema berbasis versi terurut + tabel `migrations` sebagai ledger.
 * Idempoten: migrasi yang sudah dijalankan tidak diulang; setiap migrasi
 * juga aman dipanggil ulang (IF NOT EXISTS / try-catch ADD COLUMN).
 *
 *   - Dijalankan otomatis oleh app/bootstrap.php (DB lama ikut upgrade).
 *   - CLI: php migrate.php  (status + jalankan) — untuk ops manual.
 *   - Aturan tambah migrasi baru: id mundur (YYYYMMDDNNNN), callable idempoten,
 *     JANGAN pernah mengubah id lama yang sudah dirilis.
 */

declare(strict_types=1);

function migrations_table(): void
{
    $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    db()->exec("CREATE TABLE IF NOT EXISTS migrations (id $auto, mid VARCHAR(40) UNIQUE NOT NULL, ran_at VARCHAR(30), note VARCHAR(190))");
}

/** Ledger migrasi — daftar id yang sudah dijalankan */
function migrations_ran(): array
{
    try {
        migrations_table();
        return db()->query('SELECT mid FROM migrations')->fetchAll(PDO::FETCH_COLUMN) ?: [];
    } catch (Throwable) {
        return [];
    }
}

/**
 * Registry migrasi — berurutan, idempoten.
 * @return array<string, array{fn:callable, note:string}>
 */
function migrations_registry(): array
{
    return [

        /* Baseline v1.4.0 — penanda untuk instalasi lama; tidak mengubah apa pun. */
        '202612180001-baseline' => [
            'note' => 'Baseline skema v1.4.0 (install_schema sudah menangani)',
            'fn'   => function (): void {
                // no-op — ledger saja
            },
        ],

        /* Jadwal publikasi (Roadmap #54): kolom products.published_at +
           normalisasi articles.published_at yang campur format (bug urutan tanggal). */
        '202612180002-published-at' => [
            'note' => 'Kolom products.published_at + normalisasi tanggal artikel numeric → ISO',
            'fn'   => function (): void {
                try {
                    db()->exec("ALTER TABLE products ADD COLUMN published_at VARCHAR(30) NULL");
                } catch (Throwable) {
                }
                /* Kolom articles.published_at dibuat sejak awal; pastikan juga ada */
                try {
                    db()->exec("ALTER TABLE articles ADD COLUMN published_at VARCHAR(30)");
                } catch (Throwable) {
                }
                /* Normalisasi: seed lama menyimpan int timestamp, admin menyimpan
                   ISO-8601 → ORDER BY VARCHAR memberi urutan salah. Seragamkan ke ISO. */
                try {
                    $rows = db()->query("SELECT id, published_at FROM articles
                        WHERE published_at IS NOT NULL AND published_at != ''
                          AND LTRIM(published_at) NOT LIKE '2%'")->fetchAll();
                    $st = db()->prepare('UPDATE articles SET published_at = ? WHERE id = ?');
                    foreach ($rows as $r) {
                        $ts = is_numeric($r['published_at'])
                            ? (int)$r['published_at']
                            : (strtotime($r['published_at']) ?: time());
                        $st->execute([date('c', $ts < 1e12 ? $ts : (int)($ts / 1000)), $r['id']]);
                    }
                } catch (Throwable) {
                }
            },
        ],

        /* Kategori artikel (Roadmap #53): kolom articles.cat */
        '202612180003-article-cat' => [
            'note' => 'Kolom articles.cat (kategori artikel bebas, label pendek)',
            'fn'   => function (): void {
                try {
                    db()->exec("ALTER TABLE articles ADD COLUMN cat VARCHAR(80) DEFAULT ''");
                } catch (Throwable) {
                }
            },
        ],

        /* API publik read-only (Roadmap #89): tabel rate-limit per menit per IP. */
        '202612180004-api-rate' => [
            'note' => 'Tabel api_rate — rate limit API publik 60 req/menit/IP',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS api_rate (id $auto, ip VARCHAR(60) NOT NULL,
                    slot VARCHAR(14) NOT NULL, hits INT DEFAULT 1)");
                try {
                    db()->exec('CREATE UNIQUE INDEX idx_apirate_unique ON api_rate (ip, slot)');
                } catch (Throwable) {
                }
            },
        ],

        /* Tag produk bebas (Roadmap #38): tags + product_tags many-to-many. */
        '202612180005-product-tags' => [
            'note' => 'Tabel tags + product_tags (tag bebas many-to-many, filter katalog & landing /tag/)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS tags (id $auto, slug VARCHAR(190) UNIQUE NOT NULL, name VARCHAR(190) NOT NULL)");
                db()->exec('CREATE TABLE IF NOT EXISTS product_tags (product_id INT NOT NULL, tag_id INT NOT NULL)');
                try {
                    db()->exec('CREATE UNIQUE INDEX idx_producttags_unique ON product_tags (product_id, tag_id)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_producttags_tag ON product_tags (tag_id)');
                } catch (Throwable) {
                }
            },
        ],

        /* Revisi konten (Roadmap #56): snapshot 5 terakhir per artikel/halaman. */
        '202612180006-revisions' => [
            'note' => 'Tabel revisions — snapshot konten artikel/halaman, restore 1-klik',
            'fn'   => function (): void {
                $auto  = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                $text  = db_driver() === 'mysql' ? 'LONGTEXT' : 'TEXT';
                db()->exec("CREATE TABLE IF NOT EXISTS revisions (id $auto, entity VARCHAR(20) NOT NULL,
                    entity_id INT NOT NULL, data $text NOT NULL, created_by VARCHAR(120), created_at VARCHAR(30))");
                try {
                    db()->exec('CREATE INDEX idx_revisions_entity ON revisions (entity, entity_id)');
                } catch (Throwable) {
                }
            },
        ],

        /* Banner promo manager (Roadmap #69). */
        '202612180007-banners' => [
            'note' => 'Tabel banners — banner promo berperiode untuk beranda (Roadmap #69)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS banners (id $auto, title VARCHAR(190), image VARCHAR(255),
                    url VARCHAR(500), place VARCHAR(30) DEFAULT 'home', start_at VARCHAR(30) NULL,
                    end_at VARCHAR(30) NULL, sort INT DEFAULT 0, active INT DEFAULT 1)");
            },
        ],

        /* Riwayat harga internal (Roadmap #37) — khusus admin, tanpa harga publik. */
        '202612180008-price-history' => [
            'note' => 'Tabel price_history — log perubahan harga internal admin + grafik (Roadmap #37)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS price_history (id $auto, product_id INT NOT NULL,
                    price INT NOT NULL, changed_by VARCHAR(120), created_at VARCHAR(30))");
                try {
                    db()->exec('CREATE INDEX idx_pricehistory_prod ON price_history (product_id, created_at)');
                } catch (Throwable) {
                }
            },
        ],

        /* Testimoni foto (Roadmap #59): kolom testimonials.photo. */
        '202612180009-testimonial-photo' => [
            'note' => 'Kolom testimonials.photo + aggregateRating JSON-LD (Roadmap #59)',
            'fn'   => function (): void {
                try {
                    db()->exec('ALTER TABLE testimonials ADD COLUMN photo VARCHAR(255)');
                } catch (Throwable) {
                }
            },
        ],

        /* Multi-gudang stok (Roadmap #95): branches + product_stock per lokasi. */
        '202612180010-multigudang' => [
            'note' => 'Tabel branches + product_stock — stok per gudang (Roadmap #95), seed Glodok & Gudang Timur',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS branches (id $auto, code VARCHAR(20) UNIQUE NOT NULL,
                    name VARCHAR(120) NOT NULL, address VARCHAR(255), active INT DEFAULT 1, sort INT DEFAULT 0)");
                db()->exec("CREATE TABLE IF NOT EXISTS product_stock (product_id INT NOT NULL,
                    branch_id INT NOT NULL, qty INT DEFAULT 0, updated_at VARCHAR(30))");
                try {
                    db()->exec('CREATE UNIQUE INDEX idx_prodstock_unique ON product_stock (product_id, branch_id)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_prodstock_branch ON product_stock (branch_id)');
                } catch (Throwable) {
                }
                /* Seed 2 gudang bawaan sesuai operasi PT Sentra Indoklima —
                   hanya bila tabel masih kosong (idempoten). */
                try {
                    if ((int)db()->query('SELECT COUNT(*) n FROM branches')->fetch()['n'] === 0) {
                        $st = db()->prepare('INSERT INTO branches (code, name, address, active, sort) VALUES (?,?,?,?,?)');
                        $st->execute(['GLO', 'Gudang Glodok', 'Harco Glodok Lt.5 Blok F10, Jakarta Barat', 1, 0]);
                        $st->execute(['TIM', 'Gudang Timur', 'Cakung, Jakarta Timur', 1, 1]);
                    }
                } catch (Throwable) {
                }
            },
        ],

        /* Media library v2 (Roadmap #52): folder/album + alt-text per bahasa. */
        '202612180011-media-v2' => [
            'note' => 'Kolom media.folder + media.alt_id/_en/_zh — album & alt-text 3 bahasa (Roadmap #52)',
            'fn'   => function (): void {
                foreach ([
                    ['folder', "VARCHAR(120) DEFAULT ''"],
                    ['alt_id', 'VARCHAR(255)'],
                    ['alt_en', 'VARCHAR(255)'],
                    ['alt_zh', 'VARCHAR(255)'],
                ] as [$col, $type]) {
                    try {
                        db()->exec("ALTER TABLE media ADD COLUMN $col $type");
                    } catch (Throwable) {
                    }
                }
            },
        ],

        /* Produk bundling (Roadmap #39): paket 2+ SKU — TANPA harga publik
           (kebijakan PT Sentra Indoklima), penawaran tetap via WhatsApp. */
        '202612180012-bundling' => [
            'note' => 'Tabel bundles + bundle_items — paket bundling 2+ SKU (Roadmap #39)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                $text = db_driver() === 'mysql' ? 'LONGTEXT' : 'TEXT';
                db()->exec("CREATE TABLE IF NOT EXISTS bundles (id $auto, slug VARCHAR(190) UNIQUE NOT NULL,
                    title_id VARCHAR(190), title_en VARCHAR(190), title_zh VARCHAR(190),
                    short_id $text, short_en $text, short_zh $text,
                    badge VARCHAR(60), image VARCHAR(255), active INT DEFAULT 1, sort INT DEFAULT 0,
                    created_at VARCHAR(30), updated_at VARCHAR(30))");
                db()->exec('CREATE TABLE IF NOT EXISTS bundle_items (bundle_id INT NOT NULL,
                    product_id INT NOT NULL, qty INT DEFAULT 1, sort INT DEFAULT 0)');
                try {
                    db()->exec('CREATE UNIQUE INDEX idx_bundleitems_unique ON bundle_items (bundle_id, product_id)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_bundleitems_bundle ON bundle_items (bundle_id)');
                } catch (Throwable) {
                }
            },
        ],

        /* Riwayat mutasi stok (Roadmap #95 lanjutan): transfer antar gudang,
           pemasukan & pengeluaran — audit trail lengkap. */
        '202612180013-stock-moves' => [
            'note' => 'Tabel stock_moves — riwayat mutasi stok antar gudang + masuk/keluar (Roadmap #95 lanjutan)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS stock_moves (id $auto,
                    product_id INT NOT NULL, from_branch_id INT NULL, to_branch_id INT NULL,
                    qty INT NOT NULL DEFAULT 0, kind VARCHAR(12) DEFAULT 'transfer',
                    note VARCHAR(255), created_by VARCHAR(120), created_at VARCHAR(30))");
                try {
                    db()->exec('CREATE INDEX idx_stockmoves_prod ON stock_moves (product_id, created_at)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_stockmoves_from ON stock_moves (from_branch_id)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_stockmoves_to ON stock_moves (to_branch_id)');
                } catch (Throwable) {
                }
            },
        ],

        /* Heatmap-lite (Roadmap #67): telemetri first-party TANPA PII —
           depth scroll (25/50/75/100) & zona klik (x,y dalam % dokumen).
           Aktif hanya bila setting heat_enabled = 1. */
        '202612180014-heat-events' => [
            'note' => 'Tabel heat_events — heatmap-lite scroll depth & klik per halaman (Roadmap #67)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                db()->exec("CREATE TABLE IF NOT EXISTS heat_events (id $auto,
                    d VARCHAR(10) NOT NULL, path VARCHAR(190) NOT NULL,
                    kind VARCHAR(10) NOT NULL DEFAULT 'scroll', val VARCHAR(24) NOT NULL,
                    lang VARCHAR(5) DEFAULT '', created_at VARCHAR(30))");
                try {
                    db()->exec('CREATE INDEX idx_heat_d ON heat_events (d)');
                } catch (Throwable) {
                }
                try {
                    db()->exec('CREATE INDEX idx_heat_path ON heat_events (path, kind)');
                } catch (Throwable) {
                }
            },
        ],

        /* Portal reseller (Roadmap #97): pencatatan pelanggan grosir + riwayat
           permintaan penawaran — TANPA harga publik (kebijakan produk). */
        '202612180015-reseller' => [
            'note' => 'Tabel customers + customer_quotes — portal reseller pencatatan (Roadmap #97)',
            'fn'   => function (): void {
                $auto = db_driver() === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
                $text = db_driver() === 'mysql' ? 'LONGTEXT' : 'TEXT';
                db()->exec("CREATE TABLE IF NOT EXISTS customers (id $auto,
                    name VARCHAR(150) NOT NULL, company VARCHAR(190) DEFAULT '',
                    email VARCHAR(190) UNIQUE NOT NULL, phone VARCHAR(40) DEFAULT '',
                    password_hash VARCHAR(255) NOT NULL,
                    status VARCHAR(12) DEFAULT 'pending',
                    note VARCHAR(500) DEFAULT '', lang VARCHAR(5) DEFAULT 'id',
                    created_at VARCHAR(30), last_login VARCHAR(30))");
                db()->exec("CREATE TABLE IF NOT EXISTS customer_quotes (id $auto,
                    customer_id INT NOT NULL, subject VARCHAR(255) DEFAULT '',
                    message $text NOT NULL, status VARCHAR(12) DEFAULT 'baru',
                    admin_note VARCHAR(500) DEFAULT '', created_at VARCHAR(30),
                    updated_at VARCHAR(30))");
                try {
                    db()->exec('CREATE INDEX idx_custquotes_cust ON customer_quotes (customer_id, created_at)');
                } catch (Throwable) {
                }
            },
        ],

        /* v1.9.5 — (a) Nama kontak WA #1 memakai gelar lengkap pemilik.
           (b) Hapus FAQ janji "ganti 2x lipat" — klaim kompensasi dianggap
           terlalu berat/mengikat secara hukum (permintaan pemilik). */
        '202612240001-wa-name-faq-original' => [
            'note' => 'wa_name_1 → Tn. H. Gugun Gunara, S.E. + hapus FAQ janji ganti 2x lipat',
            'fn'   => function (): void {
                // (a) Normalkan nama kontak WA (hanya bila masih bentuk
                //     pendek/bawaan lama — tidak menimpa kustomisasi lain).
                $waMap = [
                    'wa_name_1' => ['Gugun Gunara', 'Gugun', ''],
                    'wa_name_2' => ['Aceng Kurnia', 'Aceng', ''],
                ];
                $targets = [
                    'wa_name_1' => 'Tn. H. Gugun Gunara, S.E.',
                    'wa_name_2' => 'Mr. Aceng Kurnia',
                ];
                foreach ($waMap as $key => $olds) {
                    try {
                        $ph = implode(', ', array_fill(0, count($olds), '?'));
                        $st = db()->prepare("UPDATE settings SET value = ? WHERE `key` = ? AND value IN ($ph)");
                        $st->execute(array_merge([$targets[$key]], [$key], $olds));
                    } catch (Throwable $e) {
                        error_log('[KOMPRESA] migrasi ' . $key . ': ' . $e->getMessage());
                    }
                }
                // (b) Faq janji 2x lipat dihapus dari situs (DB live).
                try {
                    db()->exec("DELETE FROM faqs WHERE question_id LIKE 'Apakah semua produk di KOMPRESA original%'");
                } catch (Throwable $e) {
                    error_log('[KOMPRESA] migrasi hapus faq original: ' . $e->getMessage());
                }
            },
        ],

        /* v1.9.7 — Kontak WA resmi tinggal 2 (Gugun + Aceng) sesuai arahan
           pemilik: hapus setting kontak ke-3 dari DB live, baik di seed
           lama maupun kustomisasi lain. */
        '202612240002-wa-2-kontak' => [
            'note' => 'hapus kontak WA ke-3 (wa_name_3/wa_number_3/wa_role_3) — tim resmi 2 orang',
            'fn'   => function (): void {
                try {
                    db()->exec("DELETE FROM settings WHERE `key` IN ('wa_name_3', 'wa_number_3', 'wa_role_3')");
                } catch (Throwable $e) {
                    error_log('[KOMPRESA] migrasi wa-2-kontak: ' . $e->getMessage());
                }
            },
        ],
    ];
}

/**
 * Jalankan semua migrasi tertunda (berurutan, satu transaksi mental per migrasi).
 * @return array{ran:string[], skipped:int, errors:string[]}
 */
function migrations_run(bool $forceLog = false): array
{
    $out = ['ran' => [], 'skipped' => 0, 'errors' => []];
    try {
        migrations_table();
    } catch (Throwable $e) {
        $out['errors'][] = 'tabel migrations: ' . $e->getMessage();
        return $out;
    }
    $ran = migrations_ran();
    $stIns = db()->prepare('INSERT INTO migrations (mid, ran_at, note) VALUES (?,?,?)');
    foreach (migrations_registry() as $mid => $m) {
        if (!$forceLog && in_array($mid, $ran, true)) {
            $out['skipped']++;
            continue;
        }
        try {
            ($m['fn'])();
            $stIns->execute([$mid, date('c'), $m['note']]);
            $out['ran'][] = $mid;
        } catch (Throwable $e) {
            $out['errors'][] = $mid . ': ' . $e->getMessage();
            error_log('[KOMPRESA] migrasi ' . $mid . ' gagal: ' . $e->getMessage());
        }
    }
    if ($out['ran']) {
        error_log('[KOMPRESA] migrasi dijalankan: ' . implode(', ', $out['ran']));
    }
    return $out;
}

/** Ringkasan status utk CLI / admin: mid, note, status */
function migrations_status(): array
{
    $ran = migrations_ran();
    $out = [];
    foreach (migrations_registry() as $mid => $m) {
        $out[] = [
            'mid'  => $mid,
            'note' => $m['note'],
            'done' => in_array($mid, $ran, true),
        ];
    }
    return $out;
}
