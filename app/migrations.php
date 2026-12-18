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
