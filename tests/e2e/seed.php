<?php
/**
 * KOMPRESA CMS — data uji tambahan untuk e2e (dipanggil otomatis oleh e2e.mjs; CLI only).
 * Menambah 2 pesan belum dibaca dan 2 dokumen penjualan (nama unik per run) agar widget
 * dasbor, kotak masuk, dan Kanban punya isi yang bisa diperiksa.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('CLI only');
}

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$run = date('His');
$pdo = db();
for ($i = 1; $i <= 2; $i++) {
    $pdo->prepare('INSERT INTO contact_messages (name,email,phone,subject,message,lang,ip,is_read,created_at) VALUES (?,?,?,?,?,?,?,?,?)')
        ->execute(['Uji ' . $i, 'uji' . $i . '@x.id', '0812' . $run, 'Harga produk ' . $i . '?', 'Pesan uji otomatis ' . $run, 'id', '127.0.0.1', 0, date('c')]);
}
foreach ([['A', 'draft'], ['B', 'terkirim']] as [$s, $st]) {
    $pdo->prepare('INSERT INTO documents (jenis,nomor,tanggal,customer,items,catatan,status,created_by,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)')
        ->execute(['penawaran', 'SP-E2E-' . $s . '-' . $run, date('Y-m-d'), 'Toko Uji ' . $s, '[{"desc":"Kompresor uji","qty":2,"unit":"pcs","price":1500000}]', '', $st, 'dev', date('c'), date('c')]);
}
echo "seeded run={$run}\n";
