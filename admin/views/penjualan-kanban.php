<?php
/** Papan Kanban penjualan (v1.24.0 «KASUARI EMAS») — pola Gentelella kanban / AdminLTE kanban.
 *  Kartu dokumen per kolom status. Dengan JS: seret-letakkan → POST /penjualan/status.
 *  Tanpa JS / di layar sentuh: <select> status + tombol "Ubah" di tiap kartu tetap jalan. */
$cols = ['draft' => 'Draf', 'terkirim' => 'Terkirim', 'disepakati' => 'Disepakati', 'terbit' => 'Terbit', 'lunas' => 'Lunas', 'dikirim' => 'Dikirim', 'batal' => 'Batal'];
$by = array_fill_keys(array_keys($cols), []);
foreach ($docs as $d) {
    $st = (string)$d['status'];
    if (!isset($cols[$st])) {
        $st = 'draft';
    }
    $by[$st][] = $d;
}
$jLbl = fn(string $j): string => ['penawaran' => 'Penawaran', 'invoice' => 'Invoice', 'faktur' => 'Faktur Jalan'][$j] ?? $j;
$fjenis = (string)($fjenis ?? '');
?>
<h1 style="margin:0 0 4px">Papan Kanban Penjualan</h1>
<p class="muted" style="margin-top:0">Geser kartu ke kolom status lain untuk mengubah status dokumen (atau pilih status di kartu, lalu <b>Ubah</b>). Setiap perubahan tercatat di Log Aktivitas.</p>

<div class="kb-bar">
    <a class="btn btn-glow" href="<?= u('/admin/penjualan/baru') ?>">+ Dokumen Baru</a>
    <a class="btn btn-outline" href="<?= u('/admin/penjualan') ?>">Tampilan tabel</a>
    <?php foreach (['' => 'Semua jenis', 'penawaran' => 'Penawaran', 'invoice' => 'Invoice', 'faktur' => 'Faktur Jalan'] as $j => $l): ?>
    <a class="btn btn-sm <?= $fjenis === $j ? 'btn-glow' : 'btn-outline' ?>" href="<?= u('/admin/penjualan/kanban', $j !== '' ? ['jenis' => $j] : []) ?>"><?= e($l) ?></a>
    <?php endforeach; ?>
</div>

<div class="kb" data-board>
    <?php foreach ($cols as $st => $lbl): ?>
    <section class="kb-col" data-status="<?= e($st) ?>" aria-label="Status <?= e($lbl) ?>">
        <div class="kb-head"><span><?= e($lbl) ?></span><span class="kb-count"><?= count($by[$st]) ?></span></div>
        <?php if (!$by[$st]): ?><p class="muted small" style="padding:6px 4px">Kosong — geser kartu ke sini.</p><?php endif; ?>
        <?php foreach ($by[$st] as $d):
            $items = doc_items($d);
            $total = doc_total($items);
            $t = strtotime((string)$d['tanggal']) ?: time(); ?>
        <article class="kb-card" data-id="<?= (int)$d['id'] ?>" draggable="true" aria-label="<?= e((string)$d['nomor']) ?> — <?= e($lbl) ?>">
            <div class="kb-top"><a href="<?= u('/admin/penjualan/edit/' . (int)$d['id']) ?>" title="Edit dokumen"><code><?= e((string)$d['nomor']) ?></code></a>
                <span class="pill off"><?= e($jLbl((string)$d['jenis'])) ?></span></div>
            <div class="kb-cust" title="<?= e((string)$d['customer']) ?>"><?= e((string)$d['customer']) ?></div>
            <div class="kb-meta"><span><?= e(date('d M Y', $t)) ?></span><span><?= count($items) ?> item</span></div>
            <div class="kb-meta"><span>Nilai</span><b><?= $total !== null ? e(rupiah($total)) : '<span class="muted">tanpa harga</span>' ?></b></div>
            <form method="post" class="kb-status kb-status-form" action="<?= u('/admin/penjualan/status') ?>">
                <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                <input type="hidden" name="back" value="kanban">
                <input type="hidden" name="jenis" value="<?= e($fjenis) ?>">
                <?= csrf_field() ?>
                <select name="status" class="sm" aria-label="Status dokumen <?= e((string)$d['nomor']) ?>">
                    <?php foreach ($cols as $k => $v): ?>
                    <option value="<?= e($k) ?>" <?= (string)$d['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm" type="submit">Ubah</button>
            </form>
        </article>
        <?php endforeach; ?>
    </section>
    <?php endforeach; ?>
</div>
