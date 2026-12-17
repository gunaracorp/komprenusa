<?php
/** List generik admin. Variabel: entity, title, items, cols, total/page/pages, search */
$editUrl = fn(int $id) => u('/admin/' . $entity . '/edit/' . $id);
?>
<div class="panel">
    <div class="panel-head">
        <h2><?= e($title) ?></h2>
        <div class="panel-actions">
            <?php if (isset($pages) && $pages > 1): ?>
            <form method="get" class="inline-search" action="<?= u('/admin/' . $entity) ?>">
                <input type="search" name="q" value="<?= e($search ?? '') ?>" placeholder="Cari…">
                <button class="btn btn-ghost btn-sm" type="submit">🔍</button>
            </form>
            <?php endif; ?>
            <a class="btn btn-glow btn-sm" href="<?= u('/admin/' . $entity . '/baru') ?>">+ <?= e(t('a_add_new')) ?></a>
        </div>
    </div>

    <div class="a-scroll">
        <table class="a-table">
            <thead>
            <tr>
                <th>#</th>
                <?php foreach ($cols as $c): ?><th><?= e($c[1]) ?></th><?php endforeach; ?>
                <th><?= e(t('a_actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $it): ?>
            <tr>
                <td><?= (int)$it['id'] ?></td>
                <?php foreach ($cols as $c): $v = $it[$c[0]] ?? '';
                    $fmt = $c[2] ?? ''; ?>
                <td>
                    <?php if ($fmt === 'money'): ?>
                    <?= e(money((int)$v)) ?>
                    <?php elseif ($fmt === 'bool'): ?>
                    <span class="pill <?= $v ? 'ok' : 'off' ?>"><?= $v ? '✅' : '⚪' ?></span>
                    <?php elseif ($fmt === 'cat'): ?>
                    <span class="pill ok"><?= e(($catmap[(int)$v] ?? '') !== '' ? ($catmap[(int)$v] ?? '') : '🌐 Global') ?></span>
                    <?php elseif ($fmt === 'date'): ?>
                    <?= e(date('d M Y', is_numeric($v) ? (int)$v : time())) ?>
                    <?php else: ?>
                    <?= e(excerpt_of((string)$v, 60)) ?>
                    <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <td class="row-actions">
                    <a class="btn btn-ghost btn-sm" href="<?= $editUrl((int)$it['id']) ?>"><?= e(t('a_edit')) ?></a>
                    <?php if ($entity === 'produk'): ?>
                    <a class="btn btn-ghost btn-sm" target="_blank" href="<?= u('/produk/' . $it['slug']) ?>">↗</a>
                    <form method="post" class="inline" action="<?= u('/admin/produk/duplikat/' . $it['id']) ?>" title="<?= e(t('a_duplicate')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-ghost btn-sm" type="submit">⧉</button>
                    </form>
                    <?php endif; ?>
                    <form method="post" class="inline a-confirm" action="<?= u('/admin/' . $entity . '/hapus/' . $it['id']) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (($pages ?? 1) > 1): ?>
    <nav class="a-pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="pg <?= $i === $page ? 'on' : '' ?>" href="<?= u('/admin/' . $entity, ['p' => $i, 'q' => $search ?? '']) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
    <?php endif; ?>
</div>
