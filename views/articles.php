<?php
/** Daftar artikel — grid + tag cloud + pagination. Variabel: $list, $tags */
?>
<section class="section page-head">
    <div class="wrap">
        <nav class="crumbs"><a href="<?= u('/') ?>"><?= e(t('home')) ?></a> › <span><?= e(t('sec_articles')) ?></span></nav>
        <h1 class="page-title reveal"><?= e(t('sec_articles')) ?></h1>
        <p class="page-sub reveal"><?= e(t('sec_articles_sub')) ?></p>
        <?php if ($tags): ?>
        <div class="tag-cloud reveal">
            <?php foreach ($tags as $tg => $n): ?>
            <span class="chip"><?= e($tg) ?> ×<?= (int)$n ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <?php if ($list['items']): ?>
        <div class="art-grid">
            <?php foreach ($list['items'] as $a): ?>
            <a class="art-card reveal tilt" href="<?= u('/artikel/' . $a['slug']) ?>">
                <div class="art-cover"><img src="<?= e(image_url($a['cover'])) ?>" alt="<?= e(tf($a, 'title')) ?>" loading="lazy" decoding="async" width="400" height="220"></div>
                <div class="art-body">
                    <span class="art-meta"><?= e(date('d M Y', is_numeric($a['published_at']) ? (int)$a['published_at'] : time())) ?> · <?= e(sprintf(t('read_time'), (int)$a['read_time'])) ?></span>
                    <h2><?= e(tf($a, 'title')) ?></h2>
                    <p><?= e(excerpt_of(tf($a, 'excerpt') ?: tf($a, 'content'), 110)) ?></p>
                    <span class="art-more"><?= e(t('read_more')) ?> →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php if ($list['pages'] > 1): ?>
        <nav class="pagination">
            <?php for ($i = 1; $i <= $list['pages']; $i++): ?>
            <a class="pg <?= $i === $list['page'] ? 'on' : '' ?>" href="<?= u('/artikel', ['p' => $i, 'lang' => current_lang() !== 'id' ? current_lang() : '']) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
        <?php endif; ?>
        <?php else: ?>
        <div class="empty-state"><p><?= e(t('no_results')) ?></p></div>
        <?php endif; ?>
    </div>
</section>
