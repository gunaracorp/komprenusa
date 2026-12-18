<?php /** Media library v2 (Roadmap #52): pencarian, folder/album, alt-text 3 bahasa, regenerasi, upload chip opsional.
 * Variabel: $items, $folders, $qMed, $fldMed, $totalMed, $pageMed, $pagesMed */
$editId = (int)($_GET['edit'] ?? 0);
$editRow = null;
foreach ($items as $md0) {
    if ((int)$md0['id'] === $editId) {
        $editRow = $md0;
        break;
    }
}
?>
<div class="panel">
    <div class="panel-head">
        <h2>🖼️ <?= e(t('a_media')) ?> <span class="muted" style="font-size:13px">v2 · <?= (int)$totalMed ?> file</span></h2>
        <form method="get" class="inline-search" action="<?= u('/admin/media') ?>">
            <?php if ($fldMed !== ''): ?><input type="hidden" name="folder" value="<?= e($fldMed) ?>"><?php endif; ?>
            <input type="search" name="q" value="<?= e($qMed) ?>" placeholder="Cari file…">
            <button class="btn btn-ghost btn-sm" type="submit">🔍</button>
        </form>
    </div>

    <?php /* Filter folder/album (Roadmap #52) */ ?>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin:8px 0 12px;align-items:center">
        <a class="btn <?= $fldMed === '' ? 'btn-glow' : 'btn-ghost' ?> btn-sm" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => '']) ?>">Semua</a>
        <a class="btn <?= $fldMed === '__root__' ? 'btn-glow' : 'btn-ghost' ?> btn-sm" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => '__root__']) ?>">📁 Tanpa album</a>
        <?php foreach ($folders as $fd): if ($fd['f'] === '—') continue; ?>
        <a class="btn <?= $fldMed === $fd['f'] ? 'btn-glow' : 'btn-ghost' ?> btn-sm" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => $fd['f']]) ?>">📁 <?= e($fd['f']) ?> (<?= (int)$fd['n'] ?>)</a>
        <?php endforeach; ?>
    </div>

    <form method="post" action="<?= u('/admin/media', ['q' => $qMed, 'folder' => $fldMed]) ?>" enctype="multipart/form-data" class="upload-row">
        <?= csrf_field() ?>
        <input type="file" name="file" accept="image/*" required>
        <input type="text" name="folder" value="<?= e($fldMed === '__root__' ? '' : $fldMed) ?>" placeholder="Album (opsional)" maxlength="120" style="max-width:180px">
        <label class="check" title="Sematkan chip KOMPRESA kecil di sudut gambar" style="white-space:nowrap"><input type="checkbox" name="chip"> Chip KOMPRESA</label>
        <button class="btn btn-glow btn-sm" type="submit"><?= e(t('a_upload')) ?></button>
        <small class="muted">JPG/PNG/WebP → WebP max 1600px + thumbnail 400px</small>
    </form>

    <?php /* Form metadata (muncul saat ?edit=ID): judul, album, alt-text 3 bahasa */ if ($editRow): ?>
    <div class="panel" style="margin-top:12px">
        <h2>✏️ Metadata — <?= e(excerpt_of((string)$editRow['path'], 50)) ?></h2>
        <form method="post" action="<?= u('/admin/media/simpan/' . $editRow['id'], ['q' => $qMed, 'folder' => $fldMed]) ?>" class="a-form">
            <?= csrf_field() ?>
            <div class="form-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
                <label>Judul<input type="text" name="title" value="<?= e((string)($editRow['title'] ?? '')) ?>" maxlength="190"></label>
                <label>Album/Folder<input type="text" name="folder" value="<?= e((string)($editRow['folder'] ?? '')) ?>" maxlength="120" placeholder="produk-gudang, artikel…"></label>
                <label>Alt-text (ID)<input type="text" name="alt_id" value="<?= e((string)($editRow['alt_id'] ?? '')) ?>" maxlength="255"></label>
                <label>Alt-text (EN)<input type="text" name="alt_en" value="<?= e((string)($editRow['alt_en'] ?? '')) ?>" maxlength="255"></label>
                <label>Alt-text (中文)<input type="text" name="alt_zh" value="<?= e((string)($editRow['alt_zh'] ?? '')) ?>" maxlength="255"></label>
            </div>
            <p class="muted small">Alt-text per bahasa dipakai pembaca layar &amp; SEO gambar (image sitemap menampilkan alt sebagai caption).</p>
            <div class="form-actions" style="margin-top:8px">
                <button class="btn btn-glow btn-sm" type="submit">💾 <?= e(t('a_save')) ?></button>
                <a class="btn btn-ghost btn-sm" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => $fldMed]) ?>"><?= e(t('a_cancel')) ?></a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <?php /* Aksi massal (Roadmap #52 lanjutan): regenerasi / pindah album / hapus pilih-banyak */ ?>
    <div class="panel" style="margin:10px 0">
        <form method="post" action="<?= u('/admin/media/bulk', ['q' => $qMed, 'folder' => $fldMed]) ?>" id="mediaBulkForm" class="a-form">
            <?= csrf_field() ?>
            <input type="hidden" name="ids" id="mediaBulkIds" value="[]">
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                <button class="btn btn-ghost btn-sm" type="button" id="mediaSelAll">☑ Pilih semua</button>
                <span class="muted small" id="mediaSelCount">0 dipilih</span>
                <span style="width:1px;height:20px;background:rgba(255,255,255,.15)"></span>
                <button class="btn btn-outline btn-sm" type="button" id="mediaActRegen" disabled>♻️ Regenerasi WebP</button>
                <input type="text" name="bulk_folder" id="mediaBulkFolder" placeholder="Album tujuan (kosong = tanpa album)" maxlength="120" style="max-width:220px">
                <button class="btn btn-outline btn-sm" type="button" id="mediaActFolder" disabled>📁 Pindah Album</button>
                <button class="btn btn-danger btn-sm" type="button" id="mediaActDelete" disabled>🗑 Hapus Terpilih</button>
            </div>
        </form>
    </div>

    <?php if ($items): ?>
    <div class="media-grid" id="mediaGrid">
        <?php foreach ($items as $md): ?>
        <figure class="media-card <?= (int)$md['id'] === $editId ? 'on' : '' ?>" data-id="<?= (int)$md['id'] ?>">
            <label class="media-check" title="Pilih utk aksi massal"><input type="checkbox" class="media-cb" value="<?= (int)$md['id'] ?>"></label>
            <img src="<?= e(image_url((string)$md['path'])) ?>" alt="<?= e((string)($md['alt_id'] ?? '') !== '' ? $md['alt_id'] : $md['title']) ?>" loading="lazy">
            <figcaption>
                <small><?= e(excerpt_of((string)$md['path'], 34)) ?></small>
                <?php if (trim((string)($md['folder'] ?? '')) !== ''): ?><small style="opacity:.65">📁 <?= e($md['folder']) ?></small><?php endif; ?>
                <div style="display:flex;gap:4px;margin-top:4px">
                    <a class="btn btn-ghost btn-sm" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => $fldMed, 'edit' => $md['id']]) ?>" title="Edit metadata & alt-text">✏️</a>
                    <form method="post" class="inline" action="<?= u('/admin/media/regen/' . $md['id'], ['q' => $qMed, 'folder' => $fldMed]) ?>" title="Regenerasi WebP + thumbnail 400px">
                        <?= csrf_field() ?>
                        <button class="btn btn-ghost btn-sm" type="submit" title="Regenerasi WebP + thumbnail">♻️</button>
                    </form>
                    <form method="post" class="inline a-confirm" action="<?= u('/admin/media/hapus/' . $md['id'], ['q' => $qMed, 'folder' => $fldMed]) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                    </form>
                </div>
            </figcaption>
        </figure>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="muted">Belum ada media<?= $qMed !== '' ? ' — tidak ada hasil untuk "' . e($qMed) . '"' : '' ?>. Upload gambar pertama Anda.</p>
    <?php endif; ?>

    <?php if (($pagesMed ?? 1) > 1): ?>
    <nav class="a-pagination">
        <?php for ($i = 1; $i <= $pagesMed; $i++): ?>
        <a class="pg <?= $i === $pageMed ? 'on' : '' ?>" href="<?= u('/admin/media', ['q' => $qMed, 'folder' => $fldMed, 'p' => $i]) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
    <?php endif; ?>
</div>
<script>
/* Aksi massal media (Roadmap #52 lanjutan): kumpulkan id tercentang → JSON */
(function () {
    const form = document.getElementById('mediaBulkForm');
    if (!form) return;
    const idsField = document.getElementById('mediaBulkIds');
    const counter  = document.getElementById('mediaSelCount');
    const btnAll   = document.getElementById('mediaSelAll');
    const btnRegen = document.getElementById('mediaActRegen');
    const btnMove  = document.getElementById('mediaActFolder');
    const btnDel   = document.getElementById('mediaActDelete');
    function selected() { return Array.from(document.querySelectorAll('.media-cb:checked')).map(cb => parseInt(cb.value, 10)); }
    function sync() {
        const ids = selected();
        idsField.value = JSON.stringify(ids);
        counter.textContent = ids.length + ' dipilih';
        btnRegen.disabled = btnMove.disabled = btnDel.disabled = ids.length === 0;
        btnAll.textContent = ids.length && ids.length === document.querySelectorAll('.media-cb').length ? '☐ Batal pilih' : '☑ Pilih semua';
    }
    document.getElementById('mediaGrid').addEventListener('change', sync);
    btnAll.addEventListener('click', function () {
        const boxes = Array.from(document.querySelectorAll('.media-cb'));
        const allOn = boxes.length && boxes.every(cb => cb.checked);
        boxes.forEach(cb => cb.checked = !allOn);
        sync();
    });
    btnRegen.addEventListener('click', function () { if (confirm('Regenerasi WebP + thumbnail untuk file terpilih?')) form.submit(); });
    btnMove.addEventListener('click', function () { form.submit(); });
    btnDel.addEventListener('click', function () {
        if (confirm('HAPUS PERMANEN file terpilih beserta thumbnail? Tindakan ini tidak bisa dibatalkan.')) form.submit();
    });
    sync();
})();
</script>
