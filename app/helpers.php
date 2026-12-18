<?php
/**
 * KOMPRESA CMS — Helpers
 * ----------------------
 * Escape output, slug, markdown ringan & aman, CSRF, format Rupiah,
 * upload gambar (GD → WebP), link WhatsApp, audit log, auth guard admin.
 */

declare(strict_types=1);

/* ---------- Output & string ---------- */

if (!function_exists('e')) {
    function e(mixed $v): string
    {
        return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

function slugify(string $s): string
{
    $s = strtolower(trim($s));
    if (function_exists('transliterator_transliterate')) {
        $t = @transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
        if (is_string($t) && $t !== '') {
            $s = $t;
        }
    }
    $s = preg_replace('~[^a-z0-9\x{4e00}-\x{9fa5}]+~u', '-', $s) ?? '-';
    $s = trim($s, '-');
    return $s !== '' ? substr($s, 0, 200) : 'item-' . substr(md5(uniqid()), 0, 6);
}

function money(int|float|null $n): string
{
    if ($n === null || (int)$n <= 0) {
        return current_lang() === 'zh' ? '询价' : (current_lang() === 'en' ? 'Ask price' : 'Hubungi Kami');
    }
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

function excerpt_of(string $text, int $len = 160): string
{
    $text = trim(preg_replace('~\s+~u', ' ', strip_tags($text)) ?? '');
    if (mb_strlen($text) <= $len) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $len)) . '…';
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    $ok = isset($_POST['_csrf'], $_SESSION['csrf'])
        && is_string($_POST['_csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['_csrf']);
    if (!$ok) {
        http_response_code(419);
    }
    return $ok;
}

/** Wajib untuk semua handler POST admin: hentikan bila CSRF invalid */
function csrf_guard(): void
{
    if (!csrf_check()) {
        exit;
    }
}

/* ---------- TOC otomatis artikel (Roadmap #53) ---------- */

/**
 * Ekstrak daftar isi dari konten markdown: heading ## dan ###.
 * id dihitung sama persis dengan anchor yang dipasang markdown()
 * (h-slugify(text)) — konsisten keduanya.
 * return: [[level, text, id], …]
 */
function toc_items(string $markdownRaw): array
{
    $out = [];
    foreach (explode("\n", str_replace("\r\n", "\n", $markdownRaw)) as $ln) {
        if (preg_match('~^(#{2,3})\s+(.+?)\s*#*\s*$~', trim($ln), $m)) {
            $text = trim($m[2]);
            $out[] = [strlen($m[1]), $text, 'h-' . slugify(strip_tags($text))];
        }
    }
    return $out;
}

/**
 * Timestamp tanggal artikel yang benar walau kolom campur format
 * (seed lama = int timestamp, admin = ISO-8601) — BUG-1 v1.5.0.
 * Fallback time() hanya bila nilai kosong/tak valid.
 */
function art_ts(mixed $v): int
{
    $v = trim((string)$v);
    if ($v === '') {
        return time();
    }
    if (is_numeric($v)) {
        return (int)$v > 1e12 ? (int)($v / 1000) : (int)$v;
    }
    return strtotime($v) ?: time();
}

/* ---------- Markdown ringan & aman (escape dulu, baru format) ---------- */

function markdown(string $raw): string
{
    $src  = str_replace("\r\n", "\n", $raw);
    $lines = explode("\n", $src);
    $html = [];
    $list = null;   // 'ul' | 'ol' | null
    $para = [];

    $flushPara = function () use (&$para, &$html) {
        if ($para) {
            $html[] = '<p>' . implode("\n", $para) . '</p>';
            $para = [];
        }
    };
    $closeList = function () use (&$list, &$html) {
        if ($list) {
            $html[] = "</$list>";
            $list = null;
        }
    };
    $inline = function (string $s): string {
        $s = e($s);
        $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s) ?? $s;
        $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s) ?? $s;
        $s = preg_replace('/\*([^*]+)\*/', '<em>$1</em>', $s) ?? $s;
        $s = preg_replace('/!\[([^\]]*)\]\(([^)\s]+)\)/', '<img src="$2" alt="$1" loading="lazy" decoding="async">', $s) ?? $s;
        $s = preg_replace('/\[([^\]]+)\]\(([^)\s]+)\)/', '<a href="$2" rel="noopener">$1</a>', $s) ?? $s;
        return $s;
    };

    foreach ($lines as $ln) {
        $ln = rtrim($ln);
        if ($ln === '') {
            $flushPara();
            $closeList();
            continue;
        }
        if (preg_match('~^(#{1,4})\s+(.*)$~', $ln, $m)) {
            $flushPara();
            $closeList();
            $lvl = strlen($m[1]);
            /* TOC otomatis (Roadmap #53): heading diberi id anchor stabil agar
               daftar isi di halaman artikel bisa melompat ke bagiannya. */
            $hid = 'h-' . slugify(strip_tags((string)$m[2]));
            $html[] = "<h$lvl id=\"" . e($hid) . "\">" . $inline($m[2]) . "</h$lvl>";
            continue;
        }
        if (preg_match('~^\s*[-*]\s+(.*)$~', $ln, $m)) {
            $flushPara();
            if ($list !== 'ul') {
                $closeList();
                $html[] = '<ul>';
                $list = 'ul';
            }
            $html[] = '<li>' . $inline($m[1]) . '</li>';
            continue;
        }
        if (preg_match('~^\s*\d+[.)]\s+(.*)$~', $ln, $m)) {
            $flushPara();
            if ($list !== 'ol') {
                $closeList();
                $html[] = '<ol>';
                $list = 'ol';
            }
            $html[] = '<li>' . $inline($m[1]) . '</li>';
            continue;
        }
        if (preg_match('~^>\s?(.*)$~', $ln, $m)) {
            $flushPara();
            $closeList();
            $html[] = '<blockquote><p>' . $inline($m[1]) . '</p></blockquote>';
            continue;
        }
        if (preg_match('~^(---+|\*\*\*+)$~', $ln)) {
            $flushPara();
            $closeList();
            $html[] = '<hr>';
            continue;
        }
        $closeList();
        $para[] = $inline($ln);
    }
    $flushPara();
    $closeList();
    return implode("\n", $html);
}

/* ---------- Upload gambar (GD, output WebP + thumbnail) ---------- */

function handle_image_upload(string $field, string $subdir = 'media', string $folder = '', bool $chip = false): ?string
{
    if (empty($_FILES[$field]) || !is_array($_FILES[$field]) || ($_FILES[$field]['error'] ?? 4) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK) {
        return null;
    }
    /* Hardening upload (Roadmap #8): batas ukuran 5 MB — anti upload raksasa
       yang menghabiskan disk/kuota hosting */
    if ((int)($f['size'] ?? 0) > 5 * 1024 * 1024) {
        return null;
    }
    // Validasi tipe via finfo (bukan ekstensi) — anti file jahat berkedok gambar
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) ?: '';
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
        return null;
    }
    /* Album/folder media (Roadmap #52): label logis di DB, file tetap di uploads */
    $folder = trim(mb_substr(preg_replace('~[\x00/\\]~', '', $folder) ?? '', 0, 120));

    $dirAbs  = KOMPRESA_ROOT . "/data/uploads/{$subdir}/" . date('Ym');
    if (!is_dir($dirAbs)) {
        @mkdir($dirAbs, 0775, true);
    }
    /* Nama file slug-hex tanpa input pengguna (Roadmap #8) — tanggal + random hex */
    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4));

    $img = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
    if (!$img) {
        // gambar valid tapi GD gagal proses → simpan apa adanya
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime];
        $rel = "/data/uploads/{$subdir}/" . date('Ym') . "/{$name}.{$ext}";
        move_uploaded_file($f['tmp_name'], KOMPRESA_ROOT . $rel);
        return $rel;
    }

    // Batasi dimensi maksimum 1600px
    [$w, $h] = [imagesx($img), imagesy($img)];
    $max = 1600;
    if (max($w, $h) > $max) {
        $scale = $max / max($w, $h);
        $nw = (int)round($w * $scale);
        $nh = (int)round($h * $scale);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img);
        $img = $dst;
    }
    /* Chip watermark KOMPRESA opsional (Roadmap #52) — badge kecil kanan-bawah */
    if ($chip) {
        $txt = 'KOMPRESA';
        $fw = imagefontwidth(3);
        $fh = imagefontheight(3);
        $pad = 4;
        $bw = strlen($txt) * $fw + $pad * 2;
        $bh = $fh + $pad * 2;
        $bx = max(0, imagesx($img) - $bw - 6);
        $by = max(0, imagesy($img) - $bh - 6);
        $bg = imagecolorallocatealpha($img, 11, 17, 32, 45);
        $fg = imagecolorallocate($img, 255, 255, 255);
        imagefilledrectangle($img, $bx, $by, $bx + $bw, $by + $bh, $bg);
        imagestring($img, 3, $bx + $pad, $by + $pad, $txt, $fg);
    }
    /* Fallback ramah hosting tanpa WebP (BUG-6 v1.7.0 — ditemukan uji runtime
       di PHP tanpa GD-webp): tanpa imagewebp upload sebelumnya 500 fatal.
       Sekarang simpan format asli JPG/PNG/GIF — situs tetap jalan. */
    if (!function_exists('imagewebp')) {
        $extFb = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'][$mime] ?? 'jpg';
        $relFb = "/data/uploads/{$subdir}/" . date('Ym') . "/{$name}.{$extFb}";
        switch ($extFb) {
            case 'png':  imagepng($img, KOMPRESA_ROOT . $relFb, 6); break;
            case 'gif':  imagegif($img, KOMPRESA_ROOT . $relFb); break;
            default:     imagejpeg($img, KOMPRESA_ROOT . $relFb, 86);
        }
        imagedestroy($img);
        return $relFb;
    }
    $rel = "/data/uploads/{$subdir}/" . date('Ym') . "/{$name}.webp";
    imagewebp($img, KOMPRESA_ROOT . $rel, 86);
    /* Thumbnail 400px untuk grid katalog (Roadmap #14) — $w/$h tetap dimensi asli */
    if ($w > 400 && function_exists('imagewebp')) {
        $th = (int)round($h * 400 / $w);
        $timg = imagecreatetruecolor(400, $th);
        imagecopyresampled($timg, $img, 0, 0, 0, 0, 400, $th, $w, $h);
        imagewebp($timg, KOMPRESA_ROOT . str_replace('.webp', '-thumb.webp', $rel), 82);
        imagedestroy($timg);
    }
    imagedestroy($img);
    return $rel;
}

/* ---------- WhatsApp ---------- */

/**
 * Link WhatsApp. $utm = true menambah parameter UTM agar sumber lead
 * terbaca di GA4/link tracker (Roadmap #63): utm_source=wa,
 * utm_medium=web, utm_campaign=halaman aktif.
 */
function wa_link(string $number, string $text = '', bool $utm = false): string
{
    $digits = preg_replace('/\D+/', '', $number) ?? '';
    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    }
    $url = 'https://wa.me/' . $digits;
    if ($text !== '') {
        $url .= '?text=' . rawurlencode($text);
    }
    if ($utm) {
        $camp = ltrim($GLOBALS['__route_path'] ?? '/', '/') ?: 'home';
        $url .= ($text !== '' ? '&' : '?') . 'utm_source=wa&utm_medium=web&utm_campaign=' . rawurlencode($camp);
    }
    return $url;
}

function wa_order_text(array $product): string
{
    $lang = current_lang();
    $name = tf($product, 'name');
    if ($lang === 'en') {
        return "Hello KOMPRESA, I want to ask about: {$name} (SKU " . ($product['sku'] ?? '-') . "). Is it in stock? Please send me your best quotation.";
    }
    if ($lang === 'zh') {
        return "您好 KOMPRESA，我想咨询产品：{$name}（SKU " . ($product['sku'] ?? '-') . "）。请问有现货吗？请给我最优惠的报价。";
    }
    return "Halo KOMPRESA, saya tertarik produk: {$name} (SKU " . ($product['sku'] ?? '-') . "). Apakah ready stok? Mohon penawaran terbaiknya.";
}

/** Pesan WA untuk paket bundling (Roadmap #39) — daftar SKU + qty komponen */
function bundle_wa_text(array $bundle, array $items): string
{
    $lang = current_lang();
    $name = tf($bundle, 'title');
    $rows = [];
    foreach ($items as $it) {
        $rows[] = '- ' . tf($it, 'name') . ' (SKU ' . ($it['sku'] ?: '-') . ') x' . (int)$it['item_qty'];
    }
    $list = implode("\n", $rows);
    if ($lang === 'en') {
        return "Hello KOMPRESA, I am interested in the BUNDLE package: {$name}.\nComponents:\n{$list}\nPlease send me the best bundle quotation.";
    }
    if ($lang === 'zh') {
        return "您好 KOMPRESA，我对打包套餐感兴趣：{$name}。\n组成：\n{$list}\n请给我套餐最优惠报价。";
    }
    return "Halo KOMPRESA, saya tertarik paket BUNDLING: {$name}.\nKomponen:\n{$list}\nMohon penawaran terbaik untuk paket ini.";
}

/** Pesan WA kontekstual untuk widget mengambang (per halaman, per bahasa) */
function wa_context_text(): string
{
    $lang  = current_lang();
    $page  = $GLOBALS['__route_path'] ?? '/';
    $title = html_entity_decode(seo_title(), ENT_QUOTES, 'UTF-8');
    if ($lang === 'en') {
        return "Hello KOMPRESA, I need help with: {$title} ({$page}). Please advise availability & quotation.";
    }
    if ($lang === 'zh') {
        return "您好 KOMPRESA，我想咨询：{$title}（{$page}）。请告知库存与报价。";
    }
    return "Halo KOMPRESA, saya butuh bantuan untuk: {$title} ({$page}). Mohon info stok & penawarannya.";
}

/* ---------- Cache KV berbasis tabel settings (Roadmap #17) ---------- */

/** Nilai cache dengan TTL detik; null bila kedaluwarsa / tidak ada */
function cache_get(string $key): mixed
{
    $raw = setting('cache_' . $key);
    if ($raw === '') {
        return null;
    }
    $d = json_decode($raw, true);
    if (!is_array($d) || (int)($d['exp'] ?? 0) < time()) {
        return null;
    }
    return $d['v'];
}

/** Simpan nilai cache dengan TTL detik (default 10 menit) */
function cache_set(string $key, mixed $v, int $ttl = 600): void
{
    save_setting('cache_' . $key, json_encode(['v' => $v, 'exp' => time() + $ttl], JSON_UNESCAPED_UNICODE));
}

/**
 * Hapus kunci cache (invalidasi). Lebih benar daripada cache_set($k, [], 1) —
 * nilai [] masih dianggap HIT valid selama TTL berjalan, sehingga pemanggil
 * berikutnya mendapat hasil kosong palsu (bug v1.6.0 saat pengujian runtime).
 */
function cache_clear(string $key): void
{
    try {
        db()->prepare("DELETE FROM settings WHERE `key` = ?")->execute(['cache_' . $key]);
    } catch (Throwable) {
    }
}

/* ---------- Notifikasi Telegram (Roadmap #30) ---------- */

/** Kirim pesan ke chat Telegram; no-op bila token/chat belum diatur */
function tg_notify(string $text): bool
{
    $token = trim((string)setting('tg_bot_token'));
    $chat  = trim((string)setting('tg_chat_id'));
    if ($token === '' || $chat === '') {
        return false;
    }
    try {
        $url = 'https://api.telegram.org/bot' . $token . '/sendMessage';
        $ctx = stream_context_create(['http' => [
            'method'  => 'POST',
            'timeout' => 8,
            'ignore_errors' => true,
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query(['chat_id' => $chat, 'text' => $text]),
        ]]);
        return @file_get_contents($url, false, $ctx) !== false;
    } catch (Throwable) {
        return false;
    }
}

/* ---------- Dokumen penjualan (permintaan pemilik 2026-12-17) ---------- */

/** Nomor otomatis: KN-PEN|INV|SJ-YYYYMMDD-NNN (sekuens per hari per jenis) */
function document_next_number(string $jenis): string
{
    $kode = match ($jenis) {
        'invoice' => 'INV',
        'faktur'  => 'SJ',
        default   => 'PEN',
    };
    $prefix = 'KN-' . $kode . '-' . date('Ymd') . '-';
    $st = db()->prepare('SELECT COUNT(*) AS n FROM documents WHERE nomor LIKE ?');
    $st->execute([$prefix . '%']);
    return $prefix . str_pad((string)((int)$st->fetch()['n'] + 1), 3, '0', STR_PAD_LEFT);
}

/** Parse input harga gaya Indonesia: 1.250.000 / 1250000 / 1250,5 → float */
function parse_price_id(string $s): float
{
    $s = trim(str_replace(' ', '', $s));
    if ($s === '' || strtoupper($s) === 'NULL') {
        return 0.0;
    }
    if (preg_match('~^\d{1,3}(\.\d{3})+(,\d+)?$~', $s)) {
        $s = str_replace('.', '', $s);
    }
    $s = str_replace(',', '.', $s);
    return (float)preg_replace('~[^\d.]~', '', $s);
}

/* ---------- Thumbnail produk (Roadmap #14) ---------- */

/** Path thumbnail WebP 400px bila tersedia; fallback gambar asli */
function product_thumb(array $p): string
{
    $src = product_first_image($p['images'] ?? null);
    if ($src === '' || !str_ends_with($src, '.webp')) {
        return $src !== '' ? $src : '/assets/img/placeholder.webp';
    }
    $thumb = str_replace('.webp', '-thumb.webp', $src);
    return is_file(KOMPRESA_ROOT . $thumb) ? $thumb : $src;
}

/* ---------- Anti-spam kontak (Roadmap #2 & #3) ---------- */

/** True bila sesi+IP sudah melewati batas 3 pesan per jam */
function contact_rate_exceeded(): bool
{
    try {
        $sid = session_id() ?: '-';
        $ip  = $_SERVER['REMOTE_ADDR'] ?? '-';
        $st  = db()->prepare("SELECT COUNT(*) AS n FROM contact_rate
            WHERE (sid = ? OR ip = ?) AND created_at > ?");
        $st->execute([$sid, $ip, date('c', time() - 3600)]);
        return (int)($st->fetch()['n'] ?? 0) >= 3;
    } catch (Throwable) {
        return false;
    }
}

/** Catat satu pengiriman sah + bersihkan entri lebih tua dari 2 jam */
function contact_rate_hit(): void
{
    try {
        $sid = session_id() ?: '-';
        $ip  = $_SERVER['REMOTE_ADDR'] ?? '-';
        $st  = db()->prepare('INSERT INTO contact_rate (sid, ip, created_at) VALUES (?,?,?)');
        $st->execute([$sid, $ip, date('c')]);
        db()->exec("DELETE FROM contact_rate WHERE created_at < '" . date('c', time() - 7200) . "'");
    } catch (Throwable) {
    }
}

/* ---------- Audit log ---------- */

function audit(string $action, string $entity, ?int $entityId = null, string $detail = ''): void
{
    try {
        $st = db()->prepare('INSERT INTO audit_log (user_id, user_name, action, entity, entity_id, detail, ip, created_at)
            VALUES (?,?,?,?,?,?,?,?)');
        $st->execute([
            $_SESSION['admin_id'] ?? null,
            $_SESSION['admin_name'] ?? '-',
            $action, $entity, $entityId,
            mb_substr($detail, 0, 480),
            $_SERVER['REMOTE_ADDR'] ?? '-',
            date('c'),
        ]);
    } catch (Throwable) {
    }
}

/* ---------- Auth admin ---------- */

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function admin_require(): void
{
    if (!admin_logged_in()) {
        header('Location: ' . u('/admin/login'));
        exit;
    }
    /* Session hardening (Roadmap #5): idle timeout panel admin — default 60 menit.
       Lewat batas → sesi dimusnahkan, admin diminta login ulang. */
    $idleMin = max(5, (int)(cfg()['admin_idle_minutes'] ?? 60));
    $last    = (int)($_SESSION['admin_last_active'] ?? 0);
    if ($last > 0 && (time() - $last) > $idleMin * 60) {
        audit('logout-idle', 'user', (int)$_SESSION['admin_id']);
        session_unset();
        session_destroy();
        header('Location: ' . u('/admin/login?idle=1'));
        exit;
    }
    $_SESSION['admin_last_active'] = time();
}

/** Delay anti brute-force: tidur progresif setelah beberapa gagal */
function login_throttle(): void
{
    $_SESSION['login_fails'] = ($_SESSION['login_fails'] ?? 0);
    if ($_SESSION['login_fails'] >= 3) {
        usleep(min(2000000, ($_SESSION['login_fails'] - 2) * 400000));
    }
}

/* ---------- Auth portal reseller (Roadmap #97) ----------
   Sesi terpisah dari admin — kunci sesi berbeda (customer_id),
   regenerasi id saat login, idle timeout 2 jam. */

function customer_logged_in(): bool
{
    return !empty($_SESSION['customer_id']);
}

function customer_require_login(): void
{
    if (!customer_logged_in()) {
        header('Location: ' . u('/reseller'));
        exit;
    }
    $last = (int)($_SESSION['customer_last_active'] ?? 0);
    if ($last > 0 && (time() - $last) > 7200) {
        session_unset();
        session_destroy();
        header('Location: ' . u('/reseller'));
        exit;
    }
    $_SESSION['customer_last_active'] = time();
}

function customer_logout(): void
{
    unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_last_active']);
}

/* ---------- PWA manifest dinamis (Roadmap #85) ---------- */

/**
 * Manifest PWA dinamis: shortcut mengikuti 3 kategori terpopuler
 * (pageview /kategori/* 30 hari dari view_stats; fallback urutan sort).
 * Cache 60 menit. Fallback ke file statis bila DB bermasalah.
 */
function pwa_manifest(): string
{
    $static = KOMPRESA_ROOT . '/assets/manifest.webmanifest';
    $base = json_decode((string)@file_get_contents($static), true);
    if (!is_array($base)) {
        $base = ['name' => 'KOMPRESA', 'short_name' => 'KOMPRESA', 'start_url' => '/', 'display' => 'standalone', 'icons' => []];
    }
    $shortcuts = [];
    try {
        $top = cache_get('pwa_shortcuts');
        if (!is_array($top)) {
            $start = date('Y-m-d', time() - 29 * 86400);
            $st = db()->prepare("SELECT path, SUM(hits) n FROM view_stats
                WHERE d >= ? AND kind = 'page' AND path LIKE '/kategori/%'
                GROUP BY path ORDER BY n DESC LIMIT 3");
            $st->execute([$start]);
            $top = [];
            foreach ($st->fetchAll() as $r) {
                $slug = substr((string)$r['path'], strlen('/kategori/'));
                if ($slug !== '') {
                    $top[] = $slug;
                }
            }
            if (count($top) < 3) {
                $st = db()->prepare("SELECT slug FROM categories
                    WHERE slug NOT IN ('" . implode("','", array_map([db(), 'quote'], $top)) . "')
                    ORDER BY sort ASC LIMIT " . (3 - count($top)));
                $st->execute();
                foreach ($st->fetchAll() as $r) {
                    $top[] = $r['slug'];
                }
            }
            cache_set('pwa_shortcuts', $top, 3600);
        }
        foreach (array_slice($top, 0, 3) as $slug) {
            $cat = category_by_slug((string)$slug);
            if ($cat) {
                $shortcuts[] = [
                    'name'  => tf($cat, 'name'),
                    'url'   => u('/kategori/' . $cat['slug']),
                    'icons' => [['src' => '/assets/img/brand/icon-192.png', 'sizes' => '192x192']],
                ];
            }
        }
    } catch (Throwable) {
    }
    if (!$shortcuts) {
        /* fallback = shortcut statis dari manifest bawaan */
        $shortcuts = $base['shortcuts'] ?? [];
    }
    $base['shortcuts'] = $shortcuts;
    return json_encode($base, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/* ---------- Misc view helpers ---------- */

function image_url(?string $path): string
{
    $path = trim((string)$path);
    if ($path === '') {
        return '/assets/img/placeholder.webp';
    }
    if (str_starts_with($path, 'http')) {
        return $path;
    }
    return $path;
}

function product_first_image(?string $json): string
{
    $arr = json_decode((string)$json, true);
    return is_array($arr) && $arr ? ($arr[0] ?? '') : '';
}

function product_specs(array $p): array
{
    $specs = json_decode((string)($p['specs'] ?? ''), true);
    return is_array($specs) ? $specs : [];
}

function product_features(array $p): array
{
    $key = 'features_' . current_lang();
    $arr = json_decode((string)($p[$key] ?? ''), true);
    if (!$arr) {
        $arr = json_decode((string)($p['features_id'] ?? ''), true);
    }
    return is_array($arr) ? $arr : [];
}

function sort_options(): array
{
    /* Harga disembunyikan (kebijakan penawaran via WhatsApp) — opsi harga dihapus */
    return [
        'terbaru'  => t('sort_newest'),
        'terlaris' => t('sort_bestseller'),
        'nama'     => t('sort_name'),
    ];
}

function lang_switch_url(string $lang): string
{
    /* URL subbahasa aktif → /en/... /zh/... (Roadmap #51) */
    if (function_exists('sublang_on') && sublang_on()) {
        $path = $GLOBALS['__route_path'] ?? '/';
        $plain = preg_replace('#^/index\.php#', '', u_plain($path));
        $pre   = $lang === 'id' ? '' : '/' . $lang;
        return use_rewrite() ? $pre . $plain : '/index.php' . $pre . $plain;
    }
    $qs = $_GET;
    unset($qs['r']);
    $qs['lang'] = $lang;
    $path = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($path);
    $query = http_build_query($qs);
    return ($parts['path'] ?? '/') . ($query ? '?' . $query : '');
}

function active_nav(string $prefix): bool
{
    $r = '/' . trim(route_path(), '/');
    if ($prefix === '/') {
        return $r === '/';
    }
    return str_starts_with($r, $prefix);
}
