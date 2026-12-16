<?php
/** Detail artikel — markdown render + related. Variabel: $a, $related */
?>
<section class="section page-head">
    <div class="wrap narrow">
        <nav class="crumbs">
            <a href="<?= u('/') ?>"><?= e(t('home')) ?></a> ›
            <a href="<?= u('/artikel') ?>"><?= e(t('nav_articles')) ?></a> ›
            <span><?= e(excerpt_of(tf($a, 'title'), 40)) ?></span>
        </nav>
    </div>
</section>

<section class="section article-detail">
    <div class="wrap narrow">
        <article class="art-full reveal">
            <?php if (!empty($a['cover'])): ?>
            <img class="art-hero" src="<?= e(image_url($a['cover'])) ?>" alt="<?= e(tf($a, 'title')) ?>" width="900" height="420" loading="lazy" decoding="async">
            <?php endif; ?>
            <h1 class="page-title"><?= e(tf($a, 'title')) ?></h1>
            <div class="art-info">
                <span><?= e(t('author')) ?> <?= e($a['author']) ?></span>
                <span><?= e(date('d F Y', is_numeric($a['published_at']) ? (int)$a['published_at'] : time())) ?></span>
                <span><?= e(sprintf(t('read_time'), (int)$a['read_time'])) ?></span>
            </div>
            <div class="art-content markdown"><?= markdown(tf($a, 'content')) ?></div>
            <?php if (!empty($a['tags'])): ?>
            <div class="tag-cloud">
                <?php foreach (explode(',', (string)$a['tags']) as $tg): if (trim($tg) === '') continue; ?>
                <span class="chip">#<?= e(trim($tg)) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <a class="btn btn-ghost" href="<?= u('/artikel') ?>"><?= e(t('back_articles')) ?></a>
        </article>
    </div>
</section>

<?php if ($related): ?>
<section class="section alt">
    <div class="wrap">
        <header class="sec-head reveal"><h2><?= e(t('related_articles')) ?></h2></header>
        <div class="art-grid">
            <?php foreach ($related as $ra): ?>
            <a class="art-card reveal tilt" href="<?= u('/artikel/' . $ra['slug']) ?>">
                <div class="art-body">
                    <span class="art-meta"><?= e(date('d M Y', is_numeric($ra['published_at']) ? (int)$ra['published_at'] : time())) ?></span>
                    <h3><?= e(tf($ra, 'title')) ?></h3>
                    <p><?= e(excerpt_of(tf($ra, 'excerpt') ?: tf($ra, 'content'), 90)) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
