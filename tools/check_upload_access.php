<?php
/**
 * KOMPRESA CMS — Guard akses unggahan (v1.24.3 «KASUARI EMAS IV»)
 * -------------------------------------------------------------
 * Insiden: data/.htaccess memuat "Require all denied" untuk seluruh folder data/
 * tanpa pengecualian, padahal data/uploads/ (semua gambar hasil unggah admin) ada di
 * dalamnya → SETIAP gambar unggahan 403 di storefront sejak v1.4.0. Server pengembangan
 * (php -S) mengabaikan .htaccess, sehingga hanya pemeriksaan statis ini yang
 * menangkapnya. Dijalankan di CI pada setiap push.
 *
 * Pemakaian : php tools/check_upload_access.php   (exit 0 = aman, 1 = temuan)
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$errs = [];
$read = static fn(string $p): string => is_file($p) ? (string)file_get_contents($p) : '';

$data = $read($root . '/data/.htaccess');
$uploads = $read($root . '/data/uploads/.htaccess');
/* Bagian data/.htaccess yang aktif di server dengan mod_rewrite (sebelum blok "tanpa mod_rewrite") */
$active = explode('<IfModule !mod_rewrite.c>', $data, 2)[0];
/* blok <FilesMatch …> (penolakan per ekstensi) bukan penolakan menyeluruh — buang sebelum analisis */
$active = (string)preg_replace('~<FilesMatch\b[^>]*>.*?</FilesMatch>~s', '', $active);

if (!preg_match('~RewriteRule\s+\^\(\?:\.\*/\)\?uploads/\.\+\\\.\(webp\|jpe\?g\|png\|gif\)\$\s+-\s+\[L\]~', $active)) {
    $errs[] = 'data/.htaccess: aturan allow-list gambar uploads/ (RewriteRule … - [L]) hilang';
}
if (preg_match('~^\s*(Require all denied|Deny from all)\s*$~mi', $active)) {
    $errs[] = 'data/.htaccess: penolakan menyeluruh aktif di luar blok "tanpa mod_rewrite" → SEMUA gambar unggahan 403 (bug v1.4.0–v1.24.2)';
}
if (!preg_match('~RewriteRule\s+\^\s+-\s+\[F\]~', $active)) {
    $errs[] = 'data/.htaccess: aturan penolakan "RewriteRule ^ - [F]" hilang — file privat di data/ bisa terbuka';
}
if (!preg_match('~^\s*Require all granted\s*$~mi', $uploads)) {
    $errs[] = 'data/uploads/.htaccess: "Require all granted" hilang';
}
$dep = $read($root . '/.cpanel/deploy.sh');
if (!str_contains($dep, "--include='data/uploads/.htaccess'")) {
    $errs[] = '.cpanel/deploy.sh: data/uploads/.htaccess tidak ikut disalin ke situs';
}

foreach ($errs as $e) {
    echo '✘ ', $e, "\n";
}
if ($errs) {
    echo 'UPLOAD_ACCESS_FAIL (', count($errs), " temuan)\n";
    exit(1);
}
echo "UPLOAD_ACCESS_OK — gambar unggahan diizinkan (webp/jpg/png/gif), file privat di data/ tetap ditolak\n";
