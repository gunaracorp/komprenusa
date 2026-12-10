<?php
/**
 * Kartu produk — dipakai di home, katalog, related.
 * Variabel: $p (row produk + brand_name/brand_logo/category_slug)
 */
$img    = image_url(product_first_image($p['images'] ?? null));
$disc   = !empty($p['compare_at']) && (int)$p['compare_at'] > (int)$p['price']
    ? round(((int)$p['compare_at'] - (int)$p['price']) / (int)$p['compare_at'] * 100) : 0;
$stock  = (int)($p['stock'] ?? 0) > 0;
?>
<article class="p-card reveal tilt" itemscope itemtype="https://schema.org/Product">
    <a class="p-media" href="<?= u('/produk/' . $p['slug']) ?>" itemprop="url">
        <img src="<?= e($img) ?>" alt="<?= e(tf($p, 'name')) ?> — ilustrasi produk" loading="lazy" width="400" height="300" itemprop="image">
        <?php if ($disc > 0): ?><span class="p-badge b-disc">-<?= $disc ?>%</span>
        <?php elseif ($disc === 0 && !empty($p['is_new'])): ?><span class="p-badge b-new"><?= e(t('new_label')) ?></span>
        <?php elseif (!empty($p['badge'])): ?><span class="p-badge b-hot"><?= e($p['badge']) ?></span><?php endif; ?>
        <span class="p-brand"><?= e($p['brand_name'] ?? '') ?></span>
    </a>
    <div class="p-body">
        <h3 itemprop="name"><a href="<?= u('/produk/' . $p['slug']) ?>"><?= e(tf($p, 'name')) ?></a></h3>
        <p class="p-short"><?= e(excerpt_of(tf($p, 'short'), 70)) ?></p>
        <div class="p-meta">
            <span class="p-price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                <meta itemprop="priceCurrency" content="IDR">
                <span itemprop="price" content="<?= (int)$p['price'] ?>"><?= e(money((int)$p['price'])) ?></span>
            </span>
            <span class="p-stock <?= $stock ? 'ok' : 'no' ?>"><?= $stock ? '● ' . e(t('in_stock')) : '○ ' . e(t('out_stock')) ?></span>
        </div>
        <div class="p-actions">
            <a class="btn btn-wa btn-sm" target="_blank" rel="noopener"
               href="<?= e(wa_link(setting('wa_number'), wa_order_text($p))) ?>">💬 <?= e(t('ask_price')) ?></a>
            <a class="btn btn-ghost btn-sm" href="<?= u('/produk/' . $p['slug']) ?>"><?= e(t('read_more')) ?></a>
        </div>
    </div>
</article>
