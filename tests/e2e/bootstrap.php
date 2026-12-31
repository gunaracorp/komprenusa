<?php
/**
 * KOMPRESA CMS — Bootstrap basis data UJI untuk uji end-to-end (v1.25.0 «CENDRAWASIH EMAS»)
 * ---------------------------------------------------------------------------
 * Menyiapkan `config.php` SQLite (bila belum ada), membangun skema + data seed lewat
 * bootstrap CMS, lalu membuat dua akun uji. HANYA untuk komputer pengembang dan
 * GitHub Actions (workflow e2e.yml) — Node/Playwright bukan syarat hosting.
 *
 * Pemakaian (dari root repo):
 *   php tests/e2e/bootstrap.php            # gunakan/buat config.php SQLite
 *   php tests/e2e/bootstrap.php --fresh    # hapus dulu basis data uji (jalur CI)
 *
 * Keamanan: menolak berjalan bila config.php memakai driver selain sqlite (mis. MySQL
 * produksi) dan menolak dijalankan lewat web. Kata sandi akun uji bersifat publik — jangan
 * pernah memakai basis data uji ini sebagai situs nyata.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('CLI only');
}

$root = dirname(__DIR__, 2);
$cfgFile = $root . '/config.php';
$fresh = in_array('--fresh', $argv, true);
/* Semua pesan dicetak SETELAH bootstrap CMS: menulis output sebelum session_start() membuat PHP
   mencatat peringatan "headers already sent" ke data/logs/app.log. */
$notes = [];

if (is_file($cfgFile)) {
    $cur = (array)(require $cfgFile);
    if (($cur['db']['driver'] ?? '') !== 'sqlite') {
        fwrite(STDERR, "✗ config.php memakai driver '" . (string)($cur['db']['driver'] ?? '?') . "' — bootstrap uji hanya boleh berjalan dengan SQLite. Tidak ada yang diubah.\n");
        exit(1);
    }
}
if (!is_file($cfgFile)) {
    $cfg = (array)(require $root . '/config-sample.php');
    $cfg['installed'] = true;
    $cfg['debug'] = false;
    $cfg['env_file'] = '';
    $cfg['db']['driver'] = 'sqlite';
    $cfg['db']['sqlite_path'] = $root . '/data/kompresa.sqlite';
    file_put_contents($cfgFile, "<?php\n// DIBUAT OTOMATIS oleh tests/e2e/bootstrap.php — HANYA UNTUK UJI (SQLite).\nreturn " . var_export($cfg, true) . ";\n");
    $notes[] = 'config.php uji ditulis (SQLite).';
}
$cfg = (array)(require $cfgFile);
$dbFile = (string)($cfg['db']['sqlite_path'] ?? ($root . '/data/kompresa.sqlite'));
if ($fresh) {
    foreach ([$dbFile, $dbFile . '-wal', $dbFile . '-shm', $dbFile . '-journal'] as $f) {
        if (is_file($f)) {
            unlink($f);
        }
    }
    $notes[] = 'basis data uji lama dihapus (--fresh).';
}

require $root . '/app/bootstrap.php';   /* skema + seed (self-heal) + migrasi otomatis */

$pdo = db();
$mk = function (string $name, string $email, string $role) use ($pdo): void {
    $hash = password_hash('Kompresa-Dev-2026!', PASSWORD_DEFAULT);
    $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $st->execute([$email]);
    if ($st->fetch()) {
        $pdo->prepare('UPDATE users SET password_hash = ?, role = ?, name = ? WHERE email = ?')->execute([$hash, $role, $name, $email]);
    } else {
        $pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?,?,?,?,?)')->execute([$name, $email, $hash, $role, date('c')]);
    }
};
$mk('Dev Admin', 'admin@dev.local', 'admin');
$mk('Dev Editor', 'editor@dev.local', 'editor');

foreach ($notes as $line) {
    echo $line, "\n";
}
$n = static fn(string $table): int => (int)$pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
echo "basis data uji siap: driver " . db_driver() . " · KOMPRESA " . KOMPRESA_VERSION . "\n";
printf("  produk %d · kategori %d · merek %d · artikel %d · pengguna %d (admin@dev.local, editor@dev.local)\n",
    $n('products'), $n('categories'), $n('brands'), $n('articles'), $n('users'));
