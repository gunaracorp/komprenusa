<?php
/** Pesan masuk — kotak masuk (v1.24.0 «KASUARI EMAS»): folder Semua / Belum dibaca /
 *  Sudah dibaca, "tandai semua dibaca", dan balasan cepat WhatsApp (pola Gentelella inbox). */
$folder  = (string)($folder ?? '');
$nUnread = (int)($nUnread ?? 0);
$nRead   = (int)($nRead ?? 0);
$nTotal  = (int)($nTotal ?? 0);
?>
<div class="panel">
    <div class="panel-head"><h2><?= a_icon('inbox') ?> <?= e(t('a_messages')) ?></h2>
        <?php if ($nUnread > 0): ?>
        <form method="post" action="<?= u('/admin/pesan/baca-semua') ?>" class="inline"><?= csrf_field() ?>
            <button class="btn btn-ghost btn-sm" type="submit">Tandai semua dibaca (<?= $nUnread ?>)</button></form>
        <?php endif; ?>
    </div>
    <div class="inbox-tabs" aria-label="Folder kotak masuk">
        <a class="inbox-tab <?= $folder === '' ? 'on' : '' ?>" href="<?= e(u('/admin/pesan')) ?>">Semua <span class="cnt"><?= $nTotal ?></span></a>
        <a class="inbox-tab <?= $folder === 'unread' ? 'on' : '' ?>" href="<?= e(u('/admin/pesan', ['folder' => 'unread'])) ?>">Belum dibaca <span class="cnt"><?= $nUnread ?></span></a>
        <a class="inbox-tab <?= $folder === 'read' ? 'on' : '' ?>" href="<?= e(u('/admin/pesan', ['folder' => 'read'])) ?>">Sudah dibaca <span class="cnt"><?= $nRead ?></span></a>
    </div>
    <?php if (!$items): ?><p class="muted"><?= $folder === 'unread' ? 'Tidak ada pesan yang belum dibaca. 🎉' : 'Belum ada pesan masuk.' ?></p><?php endif; ?>
    <div class="msg-list">
        <?php foreach ($items as $ms): ?>
        <details class="msg-item <?= $ms['is_read'] ? '' : 'unread' ?>">
            <summary>
                <span class="msg-dot"><?= $ms['is_read'] ? '' : '🆕' ?></span>
                <strong><?= e($ms['name']) ?></strong>
                <span class="muted"><?= e(excerpt_of((string)($ms['subject'] ?: $ms['message']), 50)) ?></span>
                <time><?= e(date('d M H:i', strtotime((string)$ms['created_at']) ?: time())) ?></time>
            </summary>
            <div class="msg-body">
                <p><strong>Telepon/WhatsApp:</strong> <a target="_blank" rel="noopener" href="<?= e(wa_link((string)$ms['phone'])) ?>"><?= e($ms['phone']) ?></a>
                   · <strong>Email:</strong> <?= e($ms['email']) ?> · <strong>Bahasa:</strong> <?= e($ms['lang']) ?></p>
                <p><strong>Subjek:</strong> <?= e($ms['subject']) ?></p>
                <blockquote><?= nl2br(e($ms['message'])) ?></blockquote>
                <div class="row-actions">
                    <?php /* Balas cepat via WhatsApp — teks sudah terisi nama & subjek (Gentelella reply) */ ?>
                    <?php if (trim((string)$ms['phone']) !== ''): ?>
                    <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener"
                       href="<?= e(wa_link((string)$ms['phone'], 'Halo ' . $ms['name'] . ', terima kasih telah menghubungi KOMPRESA. Menanggapi pesan Anda' . ($ms['subject'] !== '' ? ' "' . (string)$ms['subject'] . '"' : '') . ':')) ?>">Balas WA</a>
                    <?php endif; ?>
                    <form method="post" action="<?= u('/admin/pesan/baca/' . $ms['id']) ?>" class="inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-ghost btn-sm" type="submit">✅ Tandai dibaca</button>
                    </form>
                    <form method="post" class="inline a-confirm" action="<?= u('/admin/pesan/hapus/' . $ms['id']) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-sm" type="submit">🗑 <?= e(t('a_delete')) ?></button>
                    </form>
                </div>
            </div>
        </details>
        <?php endforeach; ?>
    </div>
</div>
