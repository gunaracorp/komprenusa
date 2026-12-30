<?php
/** Form produk — tab trilingual + SEO + spesifikasi */
$specsJson = json_decode((string)($row['specs'] ?? ''), true) ?: [];
$specsText = implode("\n", array_map(fn($k, $v) => "{$k} = {$v}", array_keys($specsJson), $specsJson));
$featuresText = fn(string $suffix) => implode("\n", json_decode((string)($row['features_' . $suffix] ?? ''), true) ?: []);
$imagesText = implode("\n", json_decode((string)($row['images'] ?? ''), true) ?: []);
$compText = implode("\n", json_decode((string)($row['compatible'] ?? ''), true) ?: []);
?>
<form method="post" action="<?= u('/admin/produk/simpan') ?>" enctype="multipart/form-data" class="a-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$id ?>">

    <div class="panel">
        <div class="tabs" id="langTabs">
            <button class="tab on" type="button" data-tab="id"><?= e(t('a_tab_id')) ?></button>
            <button class="tab" type="button" data-tab="en"><?= e(t('a_tab_en')) ?></button>
            <button class="tab" type="button" data-tab="zh"><?= e(t('a_tab_zh')) ?></button>
        </div>
        <p class="muted tab-tip"><?= e(t('a_tab_tip')) ?></p>

        <div class="tab-pane on" data-pane="id">
            <label><?= e(t('a_products')) ?> (ID) *<input type="text" name="name_id" id="fnameId" data-slug-auto="fslug" value="<?= e($row['name_id'] ?? '') ?>" required></label>
            <label>Ringkasan (ID)<textarea name="short_id" rows="2"><?= e($row['short_id'] ?? '') ?></textarea></label>
            <label>Deskripsi (ID)<textarea name="desc_id" rows="5"><?= e($row['desc_id'] ?? '') ?></textarea></label>
            <label><?= e(t('a_features')) ?> (ID)<textarea name="features_id" rows="4" placeholder="Garansi resmi distributor&#10;Harga grosir untuk teknisi"><?= e($featuresText('id')) ?></textarea></label>
        </div>
        <div class="tab-pane" data-pane="en">
            <label>Name (EN)<input type="text" name="name_en" value="<?= e($row['name_en'] ?? '') ?>"></label>
            <label>Summary (EN)<textarea name="short_en" rows="2"><?= e($row['short_en'] ?? '') ?></textarea></label>
            <label>Description (EN)<textarea name="desc_en" rows="5"><?= e($row['desc_en'] ?? '') ?></textarea></label>
            <label>Highlights (EN)<textarea name="features_en" rows="4"><?= e($featuresText('en')) ?></textarea></label>
        </div>
        <div class="tab-pane" data-pane="zh">
            <label>名称（中文）<input type="text" name="name_zh" value="<?= e($row['name_zh'] ?? '') ?>"></label>
            <label>摘要（中文）<textarea name="short_zh" rows="2"><?= e($row['short_zh'] ?? '') ?></textarea></label>
            <label>描述（中文）<textarea name="desc_zh" rows="5"><?= e($row['desc_zh'] ?? '') ?></textarea></label>
            <label>亮点（中文）<textarea name="features_zh" rows="4"><?= e($featuresText('zh')) ?></textarea></label>
        </div>
    </div>

    <div class="form-grid">
        <div class="panel">
            <h2>💰 Harga & Stok</h2>
            <label><?= e(t('a_price')) ?> *<input type="text" name="price" value="<?= e((string)($row['price'] ?? '0')) ?>" required></label>
            <label><?= e(t('a_compare_at')) ?><input type="text" name="compare_at" value="<?= e((string)($row['compare_at'] ?? '')) ?>"></label>
            <label><?= e(t('a_stock')) ?><input type="number" name="stock" value="<?= e((string)($row['stock'] ?? '')) ?>"></label>
            <?php /* Stok per gudang (Roadmap #95) — input qty per lokasi */ if (!empty($branches)): ?>
            <div style="margin:4px 0 2px;font-size:12px;opacity:.75">🏬 <?= e(t('stock_branch')) ?>:</div>
            <?php foreach ($branches as $br): ?>
            <div class="row2">
                <label><?= e($br['name']) ?> <small style="opacity:.6"><?= e($br['code']) ?><?= (int)$br['active'] === 0 ? ' (nonaktif)' : '' ?></small>
                    <input type="number" min="0" name="branch_qty[<?= (int)$br['id'] ?>]" value="<?= e((string)($stockOf[(int)$br['id']]['qty'] ?? '')) ?>" placeholder="—">
                </label>
            </div>
            <?php endforeach; ?>
            <p class="muted small"><?= e(t('stock_branch_hint')) ?></p>
            <?php endif; ?>
            <label><?= e(t('availability')) ?>
                <select name="availability">
                    <?php $avNow = (string)($row['availability'] ?? 'ready') ?: 'ready'; ?>
                    <option value="ready" <?= $avNow === 'ready' ? 'selected' : '' ?>><?= e(t('avail_ready')) ?></option>
                    <option value="preorder" <?= $avNow === 'preorder' ? 'selected' : '' ?>><?= e(t('avail_preorder')) ?></option>
                    <option value="habis" <?= $avNow === 'habis' ? 'selected' : '' ?>><?= e(t('avail_out')) ?></option>
                </select></label>
            <div class="row2">
                <label>Unit<input type="text" name="unit" value="<?= e((string)($row['unit'] ?? 'unit')) ?>"></label>
                <label>Min. Order<input type="number" name="min_order" min="1" value="<?= (int)($row['min_order'] ?? 1) ?>"></label>
            </div>
        </div>
        <div class="panel">
            <h2>🗂️ Klasifikasi</h2>
            <label>SKU<input type="text" name="sku" value="<?= e((string)($row['sku'] ?? '')) ?>"></label>
            <label><?= e(t('a_slug')) ?>
                <span class="slug-row">
                    <input type="text" name="slug" id="fslug" value="<?= e((string)($row['slug'] ?? '')) ?>">
                    <button type="button" class="btn-slug" data-slug-for="fslug" data-slug-src="#fnameId" title="Buat slug otomatis dari nama produk">⚡ Slug</button>
                </span>
            </label>
            <label><?= e(t('a_brands')) ?>
                <select name="brand_id">
                    <option value="">—</option>
                    <?php foreach ($brands as $b): ?>
                    <option value="<?= (int)$b['id'] ?>" <?= (int)($row['brand_id'] ?? 0) === (int)$b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><?= e(t('a_categories')) ?>
                <select name="category_id">
                    <option value="">—</option>
                    <?php foreach ($cats as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)($row['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name_id']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tag bebas — tambah satu per satu (Roadmap #38 + v1.9.9)</label>
            <div class="tag-chips" data-name="tags" data-max="20"
                 data-suggestions='<?= e(json_encode(array_values($tagSuggest ?? []), JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'>
                <input type="hidden" name="tags" value="<?= e($tagsText ?? '') ?>">
                <div class="tc-row">
                    <span class="tc-chips"></span>
                    <input class="tc-input" type="text" autocomplete="off"
                           placeholder="Ketik tag lalu tekan Enter — mis. inverter ↵">
                </div>
                <div class="tc-meta">
                    <span class="tc-count">0/20</span>
                    <span class="tc-hint">Enter/koma = tambah · Backspace = hapus terakhir · × = hapus satu per satu</span>
                </div>
                <div class="tc-pop" aria-label="Tag populer — klik untuk menambah"></div>
                <div class="tc-dd" role="listbox" aria-label="Saran tag"></div>
            </div>
            <p class="muted small">Tag muncul di detail produk &amp; halaman kluster <code>/tag/{slug}</code> yang ikut sitemap. Maks 20 tag.</p>
        </div>
        <div class="panel">
            <h2>📌 Badge & Status</h2>
            <label>Badge<input type="text" name="badge" value="<?= e((string)($row['badge'] ?? '')) ?>" placeholder="TERLARIS / PROMO"></label>
            <label><?= e(t('warranty')) ?><input type="text" name="warranty" value="<?= e((string)($row['warranty'] ?? '')) ?>"></label>
            <label>URL Video (opsional)<input type="url" name="video_url" value="<?= e((string)($row['video_url'] ?? '')) ?>" placeholder="https://www.youtube.com/watch?v=..."></label>
            <?php $pAt = trim((string)($row['published_at'] ?? '')); ?>
            <label>🕒 Jadwal publikasi (opsional — Roadmap #54)<input type="datetime-local" name="published_at" value="<?= $pAt !== '' ? e(date('Y-m-d\TH:i', strtotime($pAt) ?: time())) : '' ?>"></label>
            <p class="muted small">Kosong = langsung tampil. Tanggal masa depan = produk baru muncul di katalog saat waktunya tiba (sitemap &amp; API ikut menunggu).</p>
            <div class="check-row">
                <?php $isEditor = ($GLOBALS['__admin_role'] ?? '') === 'editor'; ?>
                <label class="check"><input type="checkbox" name="published" <?= (int)($row['published'] ?? 1) ? 'checked' : '' ?><?= $isEditor ? ' disabled' : '' ?>> <?= e(t('a_published')) ?><?= $isEditor ? ' (editor = draft)' : '' ?></label>
                <label class="check"><input type="checkbox" name="featured" <?= (int)($row['featured'] ?? 0) ? 'checked' : '' ?>> <?= e(t('a_featured')) ?></label>
                <label class="check"><input type="checkbox" name="is_new" <?= (int)($row['is_new'] ?? 0) ? 'checked' : '' ?>> <?= e(t('new_label')) ?></label>
            </div>
        </div>
    </div>

    <div class="form-grid">
        <div class="panel">
            <h2>🔧 <?= e(t('spec')) ?></h2>
            <label><?= e(t('a_specs')) ?><textarea name="specs" rows="8" placeholder="Kapasitas = 1 PK (9.500 BTU/h)&#10;Refrigerant = R32"><?= e($specsText) ?></textarea></label>
            <label>Kompatibel Dengan (satu per baris)<textarea name="compatible" rows="4"><?= e($compText) ?></textarea></label>
        </div>
        <div class="panel">
            <h2>🖼️ <?= e(t('a_images')) ?> <span class="media-badge-hint">galeri 1–7 · slot 1 = gambar utama</span></h2>
            <div class="media-mgr" id="mediaMgr">
                <div class="media-grid" id="mediaGrid" aria-label="Galeri gambar produk — tarik untuk mengatur urutan"></div>

                <div class="media-drop" id="mediaDrop" tabindex="0" role="button" aria-label="Upload gambar">
                    <input type="file" name="image_upload[]" id="imgUpload" accept="image/jpeg,image/png,image/webp,image/gif" multiple hidden>
                    <span class="md-ico">📤</span>
                    <span class="md-txt"><b>Klik untuk pilih file</b> atau seret &amp; letakkan gambar ke sini<br>
                    <small>JPG · PNG · WebP · GIF — maks 5 MB/file, total galeri 7 gambar</small></span>
                </div>

                <div class="media-urlrow">
                    <input type="url" id="mediaUrl" placeholder="Tempel URL gambar — https://… atau /assets/img/…" inputmode="url">
                    <button type="button" class="btn btn-ghost btn-sm" id="mediaAddUrl">+ Tambah</button>
                </div>

                <div class="media-meta">
                    <span class="img-count" id="imgCount"></span>
                    <span class="media-hint">🧲 Tarik thumbnail untuk mengatur urutan · slot 1 otomatis jadi <b>gambar utama</b> (cover) di katalog &amp; OG share</span>
                </div>
                <div id="imgUploadInfo" class="img-upload-info"></div>
                <textarea name="images" id="imgUrls" hidden><?= e($imagesText) ?></textarea>
            </div>
            <script>
            /* Galeri 1–7 WordPress-style (v1.11.0 ELANG JAWA):
               thumbnail visual + drag-reorder + slot-1 cover + upload preview
               + URL quick-add + paste. Sinkron ke textarea hidden `images`;
               file yang belum di-upload dikirim sebagai token {{upload:N}} dan
               server menyisipkannya sesuai urutan tampil di sini. */
            (function () {
                var MAX = 7, MAXSZ = 5 * 1024 * 1024;
                var grid = document.getElementById('mediaGrid');
                var drop = document.getElementById('mediaDrop');
                var pick = document.getElementById('imgUpload');
                var urlIn = document.getElementById('mediaUrl');
                var urlBtn = document.getElementById('mediaAddUrl');
                var urls = document.getElementById('imgUrls');
                var count = document.getElementById('imgCount');
                var info = document.getElementById('imgUploadInfo');
                var mgr = document.getElementById('mediaMgr');
                /* Gambar tersimpan: string URL. File baru: {pending:N, preview:dataURL, file:File} */
                var items = [];
                (urls.value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean)).forEach(function (u) {
                    items.push(u);
                });

                function render() {
                    grid.innerHTML = '';
                    items.forEach(function (it, i) {
                        var src = typeof it === 'string' ? it : it.preview;
                        var d = document.createElement('div');
                        d.className = 'media-thumb' + (i === 0 ? ' is-cover' : '');
                        d.draggable = true;
                        d.dataset.idx = i;
                        d.innerHTML =
                            '<img src="' + src.replace(/"/g, '&quot;') + '" alt="">' +
                            (i === 0 ? '<span class="mt-cover">★ UTAMA</span>' : '<span class="mt-no">' + (i + 1) + '</span>') +
                            '<span class="mt-del" title="Hapus gambar ini" data-del="' + i + '">&times;</span>' +
                            '<span class="mt-move"><button type="button" data-mv="-1" title="Geser ke kiri">◀</button><button type="button" data-mv="1" title="Geser ke kanan">▶</button></span>';
                        grid.appendChild(d);
                    });
                    var n = items.length;
                    count.textContent = n + '/' + MAX + ' gambar' + (n === 0 ? ' — tambahkan minimal 1 gambar' : (n === MAX ? ' — galeri penuh' : ''));
                    count.classList.toggle('full', n >= MAX);
                    urls.value = items.map(function (it) { return typeof it === 'string' ? it : '{{upload:' + it.pending + '}}'; }).join('\n');
                }

                function addUrl() {
                    var u = (urlIn.value || '').trim();
                    if (!u) { return; }
                    if (items.length >= MAX) { warn('Galeri penuh — maksimal ' + MAX + ' gambar.'); return; }
                    items.push(u);
                    urlIn.value = '';
                    render();
                }
                urlBtn.addEventListener('click', addUrl);
                urlIn.addEventListener('keydown', function (ev) { if (ev.key === 'Enter') { ev.preventDefault(); addUrl(); } });

                function addFiles(list) {
                    var files = Array.prototype.slice.call(list || []);
                    if (!files.length) { return; }
                    var rejected = [];
                    files.forEach(function (f) {
                        if (items.length >= MAX) { rejected.push(f.name + ' (penuh)'); return; }
                        if (!/^image\//.test(f.type)) { rejected.push(f.name + ' (bukan gambar)'); return; }
                        if (f.size > MAXSZ) { rejected.push(f.name + ' (>5 MB)'); return; }
                        var rd = new FileReader();
                        rd.onload = (function (file) { return function (ev) {
                            items.push({ pending: pendingN++, preview: ev.target.result, file: file });
                            render();
                        }; })(f);
                        rd.readAsDataURL(f);
                    });
                    if (rejected.length) { warn('Dilewati: ' + rejected.join(', ')); }
                    else { info.textContent = ''; info.classList.remove('warn'); }
                }
                var pendingN = 0;
                function warn(msg) { info.textContent = '⚠️ ' + msg; info.classList.add('warn'); }

                pick.addEventListener('change', function () { addFiles(pick.files); pick.value = ''; });
                drop.addEventListener('click', function () { pick.click(); });
                ['dragenter', 'dragover'].forEach(function (evn) {
                    drop.addEventListener(evn, function (ev) { ev.preventDefault(); drop.classList.add('over'); });
                });
                ['dragleave', 'drop'].forEach(function (evn) {
                    drop.addEventListener(evn, function (ev) { ev.preventDefault(); drop.classList.remove('over'); });
                });
                drop.addEventListener('drop', function (ev) { addFiles(ev.dataTransfer.files); });
                /* Paste URL langsung ke manager */
                mgr.addEventListener('paste', function (ev) {
                    var t = (ev.clipboardData || window.clipboardData).getData('text') || '';
                    if (t && (/^https?:\/\//i.test(t.trim()) || t.trim().charAt(0) === '/')) {
                        ev.preventDefault(); urlIn.value = t.trim(); addUrl();
                    }
                });

                /* Hapus + geser (mobile-friendly) */
                grid.addEventListener('click', function (ev) {
                    var del = ev.target.closest('[data-del]');
                    if (del) { items.splice(parseInt(del.dataset.del, 10), 1); render(); return; }
                    var mv = ev.target.closest('[data-mv]');
                    if (mv) {
                        var i = parseInt(mv.closest('.media-thumb').dataset.idx, 10);
                        var j = i + parseInt(mv.dataset.mv, 10);
                        if (j >= 0 && j < items.length) {
                            var t = items[i]; items[i] = items[j]; items[j] = t; render();
                        }
                    }
                });

                /* Drag & drop reorder antar thumbnail */
                var dragIdx = -1;
                grid.addEventListener('dragstart', function (ev) {
                    var th = ev.target.closest('.media-thumb');
                    if (!th) { return; }
                    dragIdx = parseInt(th.dataset.idx, 10);
                    th.classList.add('dragging');
                    try { ev.dataTransfer.setData('text/plain', String(dragIdx)); } catch (e) {}
                    ev.dataTransfer.effectAllowed = 'move';
                });
                grid.addEventListener('dragend', function () {
                    grid.querySelectorAll('.dragging').forEach(function (el) { el.classList.remove('dragging'); });
                    grid.querySelectorAll('.drop-before').forEach(function (el) { el.classList.remove('drop-before'); });
                    dragIdx = -1;
                });
                grid.addEventListener('dragover', function (ev) {
                    if (dragIdx < 0) { return; }
                    ev.preventDefault();
                    grid.querySelectorAll('.drop-before').forEach(function (el) { el.classList.remove('drop-before'); });
                    var th = ev.target.closest('.media-thumb');
                    if (th && parseInt(th.dataset.idx, 10) !== dragIdx) { th.classList.add('drop-before'); }
                });
                grid.addEventListener('drop', function (ev) {
                    if (dragIdx < 0) { return; }
                    ev.preventDefault();
                    var th = ev.target.closest('.media-thumb');
                    if (!th) { return; }
                    var to = parseInt(th.dataset.idx, 10);
                    if (to === dragIdx) { return; }
                    var moved = items.splice(dragIdx, 1)[0];
                    items.splice(to, 0, moved);
                    render();
                });

                render();
            })();
            </script>
        </div>

    <?php /* QR code produk (Roadmap #40) — preview, unduh PNG, label cetak */ if ($id > 0): ?>
    <div class="panel">
        <h2>▦ QR Code Produk</h2>
        <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
            <img src="<?= u('/admin/produk/qr/' . $id, ['s' => 6]) ?>" alt="QR produk" width="120" height="120" style="border-radius:8px;background:#fff;padding:4px">
            <div>
                <p class="muted small">QR berisi URL halaman produk — hasil pemindaian pelanggan langsung membuka halaman ini (siap utk label rak gudang &amp; katalog cetak).</p>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">
                    <a class="btn btn-ghost btn-sm" href="<?= u('/admin/produk/qr/' . $id) ?>" download="qr-<?= e($row['sku'] ?: 'produk-' . $id) ?>.png">⬇ Unduh PNG</a>
                    <a class="btn btn-ghost btn-sm" target="_blank" href="<?= u('/admin/produk/qr-label/' . $id) ?>">🏷 Cetak label 88×50 mm</a>
                    <button class="btn btn-ghost btn-sm" type="button" data-copy-url="<?= e(u('/produk/' . (string)($row['slug'] ?? ''))) ?>">📋 Salin URL produk</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php /* Riwayat harga internal (Roadmap #37) — hanya admin, TIDAK pernah tampil publik */
    if (!empty($priceHist)): ?>
    <?php
    $hist = $priceHist;
    $nH   = count($hist);
    $minH = min(array_column($hist, 'price'));
    $maxH = max(array_column($hist, 'price'));
    $spanH = max(1, $maxH - $minH);
    $pts = [];
    foreach ($hist as $i => $h) {
        $x = $nH > 1 ? round($i * 640 / ($nH - 1), 1) : 320;
        $y = round(70 - (($h['price'] - $minH) / $spanH) * 56, 1);
        $pts[] = "{$x},{$y}";
    }
    $firstH = (int)$hist[0]['price'];
    $lastH  = (int)$hist[$nH - 1]['price'];
    $delta  = $lastH - $firstH;
    $dirTxt = $delta > 0 ? 'naik' : ($delta < 0 ? 'turun' : 'tetap');
    $dirIco = $delta > 0 ? '📈' : ($delta < 0 ? '📉' : '➖');
    $dirCol = $delta > 0 ? '#ef7c7c' : ($delta < 0 ? '#5ddba0' : '#8fa3bf');
    ?>
    <div class="panel">
        <h2>📉 Riwayat Harga (internal admin)</h2>
        <p class="muted small"><?= $dirIco ?> Harga <strong style="color:<?= $dirCol ?>"><?= $dirTxt ?></strong>
            sejak snapshot pertama — <?= e(number_format($firstH, 0, ',', '.')) ?> → <?= e(number_format($lastH, 0, ',', '.')) ?>
            (<?= $delta === 0 ? 'tidak berubah' : ($delta > 0 ? '+' : '') . e(number_format($delta, 0, ',', '.')) ?>).
            Sesuai kebijakan: harga TIDAK pernah tampil di website publik — hanya di dokumen penjualan per-pelanggan.</p>
        <svg width="660" height="90" viewBox="0 0 660 90" role="img" aria-label="Grafik riwayat harga" style="max-width:100%">
            <polyline points="<?= e(implode(' ', $pts)) ?>" fill="none" stroke="<?= $dirCol ?>" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
            <?php foreach ($pts as $i => $pt): [$px, $py] = explode(',', $pt); ?>
            <circle cx="<?= (float)$px ?>" cy="<?= (float)$py ?>" r="3.2" fill="<?= $dirCol ?>">
                <title><?= e(date('d M Y', strtotime($hist[$i]['at']))) ?> — <?= e(number_format((int)$hist[$i]['price'], 0, ',', '.')) ?></title>
            </circle>
            <?php endforeach; ?>
        </svg>
        <p class="muted small">Titik terakhir: <?= e(date('d M Y H:i', strtotime($hist[$nH - 1]['at']))) ?> · catatan otomatis hanya saat nilai harga berubah.</p>
    </div>
    <?php endif; ?>

    <div class="panel">
        <h2>📈 <?= e(t('a_seo_tab')) ?></h2>
        <label><?= e(t('a_meta_title')) ?><input type="text" name="meta_title" value="<?= e((string)($row['meta_title'] ?? '')) ?>"></label>
        <label><?= e(t('a_meta_desc')) ?><textarea name="meta_description" rows="2" maxlength="300"><?= e((string)($row['meta_description'] ?? '')) ?></textarea></label>
    </div>

    <div class="form-actions">
        <button class="btn btn-glow btn-lg" type="submit">💾 <?= e(t('a_save')) ?></button>
        <a class="btn btn-ghost" href="<?= u('/admin/produk') ?>"><?= e(t('a_cancel')) ?></a>
    </div>
</form>
