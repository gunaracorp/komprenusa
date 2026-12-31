<?php
/**
 * KOMPRESA CMS — Grafik SVG sisi server (v1.24.0 «KASUARI EMAS»)
 * ------------------------------------------------------------
 * Grafik untuk panel admin: sparkline, area-chart, donut, gauge — SEMUA
 * dibangun di server sebagai <svg> murni. Tanpa library JS, tanpa CDN:
 * - tidak bisa membuat halaman blank (tidak bergantung JavaScript),
 * - tetap terbaca saat dicetak & oleh pembaca layar (<title> + aria-label),
 * - warna ikut tema terang/gelap & warna aksen lewat kelas CSS (bukan hex).
 *
 * Dimuat hanya oleh admin/index.php — storefront tidak memakai file ini.
 */

declare(strict_types=1);

/** Angka SVG ringkas: maksimal 1 desimal, tanpa nol di ekor (format bebas locale). */
function svg_num(float $v): string
{
    $s = number_format(round($v, 1), 1, '.', '');
    return str_contains($s, '.') ? rtrim(rtrim($s, '0'), '.') : $s;
}

/** Titik (x,y) px dari deret nilai dalam kotak [pad..w-pad] × [pad..h-pad] (y dibalik). */
function svg_points(array $values, float $w, float $h, float $pad, float $max, int $padRight = 0): array
{
    $n = count($values);
    if ($n === 0) {
        return [];
    }
    $max = $max > 0 ? $max : 1.0;
    $innerW = max(1.0, $w - $pad - $padRight);
    $innerH = max(1.0, $h - 2 * $pad);
    $pts = [];
    foreach (array_values($values) as $i => $v) {
        $x = $n === 1 ? $pad + $innerW / 2 : $pad + $i * $innerW / ($n - 1);
        $y = $pad + (1 - min(1.0, max(0.0, (float)$v / $max))) * $innerH;
        $pts[] = [$x, $y];
    }
    return $pts;
}

/**
 * Path garis halus (Hermite kubik monoton — Fritsch–Carlson): lengkung tanpa
 * "menembus" (overshoot) di luar nilai asli, sehingga nilai 0 tidak pernah
 * melorot ke bawah sumbu. Dengan <= 2 titik → garis lurus.
 */
function svg_smooth_path(array $pts): string
{
    $n = count($pts);
    if ($n === 0) {
        return '';
    }
    if ($n <= 2) {
        $d = 'M' . svg_num($pts[0][0]) . ',' . svg_num($pts[0][1]);
        if ($n === 2) {
            $d .= ' L' . svg_num($pts[1][0]) . ',' . svg_num($pts[1][1]);
        }
        return $d;
    }
    $m = [];
    for ($i = 0; $i < $n - 1; $i++) {
        $m[$i] = ($pts[$i + 1][1] - $pts[$i][1]) / max(0.0001, $pts[$i + 1][0] - $pts[$i][0]);
    }
    $t = [];
    $t[0] = $m[0];
    $t[$n - 1] = $m[$n - 2];
    for ($i = 1; $i < $n - 1; $i++) {
        if ($m[$i - 1] * $m[$i] <= 0) {
            $t[$i] = 0.0;
        } else {
            $t[$i] = ($m[$i - 1] + $m[$i]) / 2;
        }
        /* batasi agar kurva tetap monoton di tiap segmen */
        foreach ([$m[$i - 1], $m[$i]] as $mm) {
            if ($mm > 0.0001) {
                $lim = 3 * abs($mm);
                if (abs($t[$i]) > $lim) {
                    $t[$i] = $t[$i] > 0 ? $lim : -$lim;
                }
            }
        }
    }
    $d = 'M' . svg_num($pts[0][0]) . ',' . svg_num($pts[0][1]);
    for ($i = 0; $i < $n - 1; $i++) {
        [$x0, $y0] = $pts[$i];
        [$x1, $y1] = $pts[$i + 1];
        $dx = ($x1 - $x0) / 3;
        $c1x = $x0 + $dx;
        $c1y = $y0 + $t[$i] * $dx;
        $c2x = $x1 - $dx;
        $c2y = $y1 - $t[$i + 1] * $dx;
        $d .= ' C' . svg_num($c1x) . ',' . svg_num($c1y) . ' ' . svg_num($c2x) . ',' . svg_num($c2y)
            . ' ' . svg_num($x1) . ',' . svg_num($y1);
    }
    return $d;
}

/** Path polyline lurus (M x,y L …) */
function svg_line_path(array $pts): string
{
    $d = '';
    foreach ($pts as $i => [$x, $y]) {
        $d .= ($i === 0 ? 'M' : ' L') . svg_num($x) . ',' . svg_num($y);
    }
    return $d;
}

/**
 * Sparkline mini (pola AdminLTE sparkline / Gentelella stat-spark): garis + area
 * transparan, 100×28 — dipakai di kartu KPI. Kosong → strip datar tipis.
 * @param array<int,float> $values
 */
function svg_sparkline(array $values, string $cls = 'spark-line', string $fillCls = 'spark-fill'): string
{
    $w = 100.0;
    $h = 28.0;
    $pad = 3.0;
    if (count($values) === 1) {
        $values = [$values[0], $values[0]];
    }
    $max = (float)max($values ?: [1]);
    $pts = svg_points(array_map('floatval', array_values($values)), $w, $h, $pad, $max);
    $line = svg_smooth_path($pts);
    if ($line === '') {
        $line = 'M' . svg_num($pad) . ',' . svg_num($h - $pad) . ' L' . svg_num($w - $pad) . ',' . svg_num($h - $pad);
    }
    $last = $pts ? end($pts) : [$w - $pad, $h - $pad];
    $area = $line . ' L' . svg_num($last[0]) . ',' . svg_num($h - $pad)
        . ' L' . svg_num($pad) . ',' . svg_num($h - $pad) . ' Z';
    $first = $pts ? $pts[0] : [$pad, $h - $pad];
    /* Titik terakhir ditandai (nilai terkini) */
    return '<svg class="' . e($cls) . '" viewBox="0 0 ' . svg_num($w) . ' ' . svg_num($h)
        . '" width="100%" height="' . svg_num($h) . '" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        . '<path class="' . e($fillCls) . '" d="' . e($area) . '"></path>'
        . '<path class="spark-stroke" d="' . e($line) . '" fill="none"></path>'
        . '<circle class="spark-dot" cx="' . svg_num($first[0]) . '" cy="' . svg_num($first[1]) . '" r="1.8"></circle>'
        . '<circle class="spark-dot" cx="' . svg_num($last[0]) . '" cy="' . svg_num($last[1]) . '" r="2.4"></circle>'
        . '</svg>';
}

/** Sparkline batang (Gentelella stat-spark batang) — 100×28 */
function svg_sparkbars(array $values, string $cls = 'spark-bars'): string
{
    $n = count($values);
    if ($n === 0) {
        return '';
    }
    $max = (float)max(array_map('floatval', $values) ?: [1]);
    if ($max <= 0) {
        $max = 1.0;
    }
    $h = 28.0;
    $bw = 100 / $n;
    $out = '<svg class="' . e($cls) . '" viewBox="0 0 100 ' . svg_num($h) . '" width="100%" height="' . svg_num($h)
        . '" preserveAspectRatio="none" aria-hidden="true" focusable="false">';
    foreach (array_values($values) as $i => $v) {
        $bh = max(6, (float)$v / $max * ($h - 4));
        $out .= '<rect x="' . svg_num($i * $bw + 0.8) . '" y="' . svg_num($h - $bh) . '" width="' . svg_num(max(0.6, $bw - 1.6))
            . '" height="' . svg_num($bh) . '" rx="1"></rect>';
    }
    return $out . '</svg>';
}

/**
 * Grafik area/garis multi-seri dengan garis bantu, label sumbu & tooltip <title>.
 * @param array<int, array{label:string, values:array<int,float>, cls:string, fill?:bool}> $series
 * @param array{labels?:array<int,string>, w?:float, h?:float, max?:float, yTicks?:int, xEvery?:int, title?:string, unit?:string} $opts
 */
function svg_area_chart(array $series, array $opts = []): string
{
    $w = (float)($opts['w'] ?? 720);
    $h = (float)($opts['h'] ?? 200);
    $yPad = 26.0;   /* ruang label Y */
    $xPad = 6.0;
    $padTop = 10.0;
    $padBottom = 22.0;
    $n = 0;
    foreach ($series as $s) {
        $n = max($n, count($s['values']));
    }
    $all = [];
    foreach ($series as $s) {
        foreach ($s['values'] as $v) {
            $all[] = (float)$v;
        }
    }
    /* Batas atas "nice": langkah 1,2,5 × 10^k → label sumbu selalu bulat
       (0,1,2,3 — bukan 1,7 / 3,3). Target 4 interval. */
    $rawMax = (float)($opts['max'] ?? 0);
    if ($rawMax <= 0) {
        $rawMax = (float)(max($all ?: [0]));
        $rawStep = $rawMax > 0 ? $rawMax / 4 : 1;
        $mag = 10 ** floor(log10($rawStep > 0 ? $rawStep : 1));
        $step = 1.0;
        foreach ([1, 2, 5, 10] as $k) {
            if ($k * $mag >= $rawStep) {
                $step = max(1.0, (float)$k * $mag);
                break;
            }
        }
        $step = max(1.0, $step);
        $max = max(1.0, ceil($rawMax / $step) * $step);
    } else {
        $max = $rawMax;
        $step = $max / 4;
    }
    $ticks = (int)round($max / $step);
    $plotW = $w - $yPad - $xPad;
    $plotH = $h - $padTop - $padBottom;
    $title = (string)($opts['title'] ?? '');
    $fmtTick = static function (float $v): string {
        if ($v >= 1000000) {
            return svg_num($v / 1000000) . 'jt';
        }
        return $v >= 1000 ? svg_num($v / 1000) . 'rb' : svg_num($v);
    };
    $out = '<svg class="chart-area-svg" viewBox="0 0 ' . svg_num($w) . ' ' . svg_num($h) . '" role="img"'
        . ($title !== '' ? ' aria-label="' . e($title) . '"' : '') . '>';
    if ($title !== '') {
        $out .= '<title>' . e($title) . '</title>';
    }
    /* garis bantu + label Y (0 di bawah sampai max di atas) */
    for ($g = 0; $g <= $ticks; $g++) {
        $yy = $padTop + $plotH - $g * $plotH / $ticks;
        $out .= '<line class="ch-grid" x1="' . svg_num($yPad) . '" y1="' . svg_num($yy) . '" x2="' . svg_num($w - $xPad)
            . '" y2="' . svg_num($yy) . '"></line>'
            . '<text class="ch-lbl" x="' . svg_num($yPad - 6) . '" y="' . svg_num($yy + 3.5) . '" text-anchor="end">' . e($fmtTick($step * $g)) . '</text>';
    }
    $xEvery = max(1, (int)($opts['xEvery'] ?? 0) ?: max(1, (int)ceil($n / 7)));
    $labels = $opts['labels'] ?? [];
    $nLab = count($labels);
    if ($nLab > 1) {
        for ($i = 0; $i < $nLab; $i++) {
            if ($i % $xEvery !== 0 && $i !== $nLab - 1) {
                continue;
            }
            $x = $yPad + $i * $plotW / ($nLab - 1);
            $anchor = $i === 0 ? 'start' : ($i === $nLab - 1 ? 'end' : 'middle');
            $out .= '<text class="ch-lbl" x="' . svg_num($x) . '" y="' . svg_num($h - 6) . '" text-anchor="' . $anchor . '">'
                . e((string)$labels[$i]) . '</text>';
        }
    }
    $first = true;
    foreach ($series as $s) {
        $vals = array_map('floatval', array_values($s['values']));
        if (count($vals) === 1) {
            $vals = [$vals[0], $vals[0]];
        }
        $pts = svg_points($vals, $plotW, $plotH, 0, $max);
        /* geser ke area plot (x mulai di yPad, y mulai di padTop) */
        $pts = array_map(fn($p) => [$p[0] + $yPad, $p[1] + $padTop], $pts);
        if (count($pts) < 2) {
            continue;
        }
        $line = svg_smooth_path($pts);
        $baseY = $padTop + $plotH;
        if (!empty($s['fill']) && $first) {
            $last = end($pts);
            $area = $line . ' L' . svg_num($last[0]) . ',' . svg_num($baseY) . ' L' . svg_num($pts[0][0]) . ',' . svg_num($baseY) . ' Z';
            $out .= '<path class="' . e($s['cls']) . ' ch-fill" d="' . e($area) . '"></path>';
        }
        $out .= '<path class="' . e($s['cls']) . ' ch-stroke" d="' . e($line) . '" fill="none"></path>';
        /* tooltip asli browser: lingkaran transparar dgn <title> */
        foreach ($pts as $i => [$x, $y]) {
            $lab = $labels[$i] ?? '';
            $unit = (string)($opts['unit'] ?? '');
            $out .= '<circle class="ch-tip" cx="' . svg_num($x) . '" cy="' . svg_num($y) . '" r="9"><title>'
                . e($lab . ($lab !== '' ? ' — ' : '') . e_num((float)($vals[$i] ?? 0)) . $unit . ' ' . $s['label'])
                . '</title></circle>';
        }
        $first = false;
    }
    return $out . '</svg>';
}

function e_num(float $v): string
{
    return number_format($v, 0, ',', '.');
}

/**
 * Donat (pola AdminLTE "Browser usage" / Gentelella donut) — cincin segmen + total
 * di tengah. Legenda dirender terpisah oleh svg_legend().
 * @param array<int, array{n:int|float, label:string, cls:string}> $segments
 */
function svg_donut(array $segments, string $caption = '', string $title = ''): string
{
    $size = 150.0;
    $r = 58.0;
    $sw = 14.0;
    $c = M_PI * 2 * $r;
    $total = 0.0;
    foreach ($segments as $s) {
        $total += max(0.0, (float)$s['n']);
    }
    $cx = $size / 2;
    $cy = $size / 2;
    $out = '<svg class="ch-donut" viewBox="0 0 ' . svg_num($size) . ' ' . svg_num($size) . '" width="100%" role="img"'
        . ($title !== '' ? ' aria-label="' . e($title) . '"' : '') . '>'
        . ($title !== '' ? '<title>' . e($title) . '</title>' : '')
        . '<circle class="ch-donut-track" cx="' . svg_num($cx) . '" cy="' . svg_num($cy) . '" r="' . svg_num($r)
        . '" fill="none" stroke-width="' . svg_num($sw) . '"></circle>';
    if ($total <= 0) {
        $out .= '<text class="ch-donut-num" x="' . svg_num($cx) . '" y="' . svg_num($cy + 1) . '" text-anchor="middle">0</text>';
        if ($caption !== '') {
            $out .= '<text class="ch-donut-cap" x="' . svg_num($cx) . '" y="' . svg_num($cy + 17) . '" text-anchor="middle">'
                . e($caption) . '</text>';
        }
        return $out . '</svg>';
    }
    /* mulai pukul 12, searah jarum jam */
    $off = 0.25 * $c;
    foreach ($segments as $s) {
        $n = max(0.0, (float)$s['n']);
        if ($n <= 0) {
            continue;
        }
        $len = $n / $total * $c;
        $out .= '<circle class="' . e($s['cls']) . ' ch-donut-seg" cx="' . svg_num($cx) . '" cy="' . svg_num($cy)
            . '" r="' . svg_num($r) . '" fill="none" stroke-width="' . svg_num($sw) . '" stroke-linecap="butt"'
            . ' stroke-dasharray="0 ' . svg_num($off) . ' ' . svg_num(max(0.01, $len - 1.5)) . ' ' . svg_num($c) . '"'
            . ' transform="rotate(-90 ' . svg_num($cx) . ' ' . svg_num($cy) . ')"><title>'
            . e($s['label'] . ': ' . e_num($n) . ' (' . round($n / $total * 100) . '%)') . '</title></circle>';
        $off += $len;
    }
    $out .= '<text class="ch-donut-num" x="' . svg_num($cx) . '" y="' . svg_num($cy + 1) . '" text-anchor="middle">'
        . e(e_num($total)) . '</text>';
    if ($caption !== '') {
        $out .= '<text class="ch-donut-cap" x="' . svg_num($cx) . '" y="' . svg_num($cy + 17) . '" text-anchor="middle">'
            . e($caption) . '</text>';
    }
    return $out . '</svg>';
}

/** Legenda donat/batang: daftar label + nilai dalam <ul> */
function svg_legend(array $segments, array $opts = []): string
{
    $total = 0.0;
    foreach ($segments as $s) {
        $total += max(0.0, (float)$s['n']);
    }
    $out = '<ul class="ch-legend">';
    foreach ($segments as $s) {
        $n = max(0.0, (float)$s['n']);
        $pct = $total > 0 ? round($n / $total * 100) : 0;
        $out .= '<li><span class="ch-swatch ' . e($s['cls']) . '"></span>'
            . '<span class="ch-legend-label">' . e((string)$s['label']) . '</span>'
            . '<span class="ch-legend-bar"><span class="' . e($s['cls']) . '" style="width:' . $pct . '%"></span></span>'
            . '<b class="ch-legend-num">' . e_num($n) . '</b></li>';
    }
    return $out . '</ul>';
}

/** Gauge setengah lingkaran (Gentelella gauge) — persen 0..100 */
function svg_gauge(float $pct, string $cls = 'ch-pv', string $title = ''): string
{
    $pct = min(100.0, max(0.0, $pct));
    $w = 180.0;
    $h = 104.0;
    $r = 70.0;
    $len = M_PI * $r;
    $cx = $w / 2;
    $cy = $h - 10;
    return '<svg class="ch-gauge" viewBox="0 0 ' . svg_num($w) . ' ' . svg_num($h) . '" width="100%" role="img"'
        . ($title !== '' ? ' aria-label="' . e($title) . '"' : '') . '>'
        . ($title !== '' ? '<title>' . e($title) . '</title>' : '')
        . '<path class="ch-gauge-track" d="M' . svg_num($cx - $r) . ' ' . svg_num($cy) . ' A' . svg_num($r) . ' ' . svg_num($r)
        . ' 0 0 1 ' . svg_num($cx + $r) . ' ' . svg_num($cy) . '" fill="none" stroke-width="12" stroke-linecap="round"></path>'
        . '<path class="' . e($cls) . ' ch-gauge-fill" d="M' . svg_num($cx - $r) . ' ' . svg_num($cy) . ' A' . svg_num($r) . ' ' . svg_num($r)
        . ' 0 0 1 ' . svg_num($cx + $r) . ' ' . svg_num($cy) . '" fill="none" stroke-width="12" stroke-linecap="round" stroke-dasharray="'
        . svg_num($len * $pct / 100) . ' ' . svg_num($len) . '"></path>'
        . '<text class="ch-gauge-num" x="' . svg_num($cx) . '" y="' . svg_num($cy - 14) . '" text-anchor="middle">'
        . round($pct) . '%</text></svg>';
}
