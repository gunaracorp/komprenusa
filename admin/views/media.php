<?php /** Media library */ ?>
<div class="panel">
    <div class="panel-head"><h2>🖼️ <?= e(t('a_media')) ?></h2></div>
    <form method="post" action="<?= u('/admin/media') ?>" enctype="multipart/form-data" class="upload-row">
        <?= csrf_field() ?>
        <input type="file" name="file" accept="image/*" required>
        <button class="btn btn-glow btn-sm" type="submit"><?= e(t('a_upload')) ?></button>
        <small class="muted">JPG/PNG/WebP → dikonversi otomatis ke WebP max 1600px</small>
    </form>

    <?php if ($items): ?>
    <div class="media-grid">
        <?php foreach ($items as $md): ?>
        <figure class="media-card">
            <img src="<?= e(image_url((string)$md['path'])) ?>" alt="<?= e($md['title']) ?>" loading="lazy">
            <figcaption>
                <small><?= e(excerpt_of((string)$md['path'], 34)) ?></small>
                <form method="post" class="inline a-confirm" action="<?= u('/admin/media/hapus/' . $md['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                </form>
            </figcaption>
        </figure>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="muted">Belum ada media. Upload gambar pertama Anda.</p>
    <?php endif; ?>
</div>
