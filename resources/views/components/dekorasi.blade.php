{{--
  Ilustrasi kue melayang di ruang kosong kiri & kanan (hanya layar ≥ 1360 px, lihat .dekorasi di app.css).
  Murni hiasan: aria-hidden, tidak bisa diklik, tidak ikut dicetak.
  Atur posisi di $item: sisi, atas (% tinggi layar), x (posisi di dalam ruang kosong 0–1), ukuran, tempo.
--}}
@php
    $garis = '#C26D4D';
    $svg = [
        // Nastar: bulat keemasan, tekstur silang, cengkih di atas
        'nastar' => '<circle cx="32" cy="35" r="19" fill="#F6DDB0" stroke="'.$garis.'" stroke-width="1.6"/>
            <path d="M22 31l4-4M21 38l11-11M24 44l15-15M30 48l12-12M37 49l7-7" stroke="'.$garis.'" stroke-width="1.1" stroke-linecap="round" opacity=".55"/>
            <path d="M32 16v-5M29 13l3 2 3-2" stroke="#8a4a2e" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        // Kastengel: batang keju bertabur titik
        'kastengel' => '<g transform="rotate(-20 32 32)"><rect x="10" y="24" width="44" height="15" rx="5" fill="#F3D79F" stroke="'.$garis.'" stroke-width="1.6"/>
            <g fill="'.$garis.'" opacity=".55"><circle cx="18" cy="29" r="1.3"/><circle cx="25" cy="34" r="1.3"/><circle cx="31" cy="28.5" r="1.3"/><circle cx="38" cy="33.5" r="1.3"/><circle cx="45" cy="29" r="1.3"/></g></g>',
        // Cookie coklat chip
        'cookie' => '<path d="M32 13c6 0 9 3 13 4s7 6 6 12 1 9-2 14-8 8-14 8-10-2-14-6-6-8-5-14 2-10 6-13 6-5 10-5z" fill="#EBC896" stroke="'.$garis.'" stroke-width="1.6"/>
            <g fill="#6B4632"><path d="M24 26l3-1 1 3-3 1z"/><path d="M37 23l3 1-1 3-3-1z"/><path d="M41 36l2 2-2 2-2-2z"/><path d="M27 40l3 0 0 3-3 0z"/><path d="M33 32l2-1 1 2-2 1z"/></g>',
        // Potongan cake berlapis dengan ceri
        'cake' => '<path d="M12 48h40V30L12 41z" fill="#F7E7D6" stroke="'.$garis.'" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M12 41l40-11v4L12 45z" fill="#F2C7CF" stroke="'.$garis.'" stroke-width="1.2" stroke-linejoin="round"/>
            <path d="M12 48h40" stroke="'.$garis.'" stroke-width="1.6"/>
            <circle cx="45" cy="27" r="3.2" fill="'.$garis.'"/><path d="M45 24c0-3 2-5 4-6" stroke="#6B4632" stroke-width="1.2" fill="none" stroke-linecap="round"/>',
        // Cupcake
        'cupcake' => '<path d="M19 37l4 17h18l4-17z" fill="#F7E7D6" stroke="'.$garis.'" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M27 38l1 15M32 38v15M37 38l-1 15" stroke="'.$garis.'" stroke-width="1" opacity=".5"/>
            <path d="M17 37c-2-6 3-10 8-8 1-6 13-7 14 0 5-2 10 2 8 8z" fill="#F4CBD3" stroke="'.$garis.'" stroke-width="1.6" stroke-linejoin="round"/>
            <circle cx="32" cy="21" r="3" fill="'.$garis.'"/>',
        // Donat bergula
        'donat' => '<circle cx="32" cy="33" r="19" fill="#E8BE8A" stroke="'.$garis.'" stroke-width="1.6"/>
            <path d="M15.5 31c2-9 9-14 16.5-14s14.5 5 16.5 14c-2 3-5 1-7 4s-5 2-7 0-5 1-7-1-5 1-7-1-4 0-5-2z" fill="#F4CBD3"/>
            <circle cx="32" cy="33" r="6" fill="#FBF8F4" stroke="'.$garis.'" stroke-width="1.6"/>
            <path d="M22 24l2 1M38 22l1 2M43 28l2-1M27 20l2-1M20 30l1 2" stroke="'.$garis.'" stroke-width="1.6" stroke-linecap="round"/>',
        // Chiffon / bundt di atas piring
        'chiffon' => '<path d="M14 44c0-12 7-20 18-20s18 8 18 20z" fill="#F5E0BE" stroke="'.$garis.'" stroke-width="1.6"/>
            <ellipse cx="32" cy="27" rx="4" ry="1.8" fill="#FBF8F4" stroke="'.$garis.'" stroke-width="1.2"/>
            <path d="M22 43c0-7 2-12 5-15M32 43V30M42 43c0-7-2-12-5-15" stroke="'.$garis.'" stroke-width="1" opacity=".5" fill="none"/>
            <path d="M9 47h46" stroke="'.$garis.'" stroke-width="1.6" stroke-linecap="round"/>',
        // Bolu gulung (spiral)
        'bolu' => '<circle cx="32" cy="32" r="19" fill="#F5E0BE" stroke="'.$garis.'" stroke-width="1.6"/>
            <path d="M32 32a2.5 2.5 0 1 1 2.5 2.5 5.5 5.5 0 1 1-5.5-5.5 8.5 8.5 0 1 1 8.5 8.5 11.5 11.5 0 1 1-11.5-11.5" fill="none" stroke="#B5694B" stroke-width="2.2" stroke-linecap="round" opacity=".75"/>',
        // Toples kue
        'toples' => '<rect x="22" y="12" width="20" height="6" rx="2" fill="#F2C7CF" stroke="'.$garis.'" stroke-width="1.6"/>
            <path d="M20 18h24v4c4 3 5 6 5 10v14a6 6 0 0 1-6 6H21a6 6 0 0 1-6-6V32c0-4 1-7 5-10z" fill="#FDFBF8" stroke="'.$garis.'" stroke-width="1.6" stroke-linejoin="round"/>
            <g fill="#F6DDB0" stroke="'.$garis.'" stroke-width="1.1"><circle cx="25" cy="44" r="5"/><circle cx="36" cy="45" r="5"/><circle cx="30" cy="36" r="5"/><circle cx="40" cy="36" r="4"/></g>',
        // Kilau kecil
        'kilau' => '<path d="M32 18c1 8 6 13 14 14-8 1-13 6-14 14-1-8-6-13-14-14 8-1 13-6 14-14z" fill="#F3D9A8" stroke="'.$garis.'" stroke-width="1.4" stroke-linejoin="round"/>',
    ];
    // sisi, atas (% tinggi layar), x (0–1 di dalam ruang kosong), ukuran px, tempo melayang (s), jeda (s), rotasi awal & puncak, geser saat scroll (px)
    $item = [
        ['nastar',    'kiri',  15, .55, 84, 9,  0,   -8,  6,  -70],
        ['kilau',     'kiri',  31, .25, 26, 6,  -2,  0,   20, -30],
        ['cupcake',   'kiri',  42, .45, 78, 11, -4,  6,   -6, 50],
        ['kastengel', 'kiri',  63, .6,  86, 10, -6,  -4,  8,  -40],
        ['donat',     'kiri',  82, .4,  72, 8,  -3,  10,  -4, 60],
        ['chiffon',   'kanan', 13, .45, 82, 10, -5,  4,   -6, 60],
        ['cookie',    'kanan', 35, .6,  76, 9,  -1,  -10, 6,  -50],
        ['kilau',     'kanan', 50, .3,  22, 7,  -3,  0,   -20, 30],
        ['cake',      'kanan', 57, .5,  84, 11, -7,  -6,  4,  40],
        ['bolu',      'kanan', 76, .4,  70, 9,  -2,  0,   40, -60],
    ];
@endphp
<div class="dekorasi" aria-hidden="true">
    @foreach ($item as [$jenis, $sisi, $atas, $x, $ukuran, $tempo, $jeda, $r0, $r1, $hanyut])
        <div class="dekorasi__item dekorasi__item--{{ $sisi }}"
             style="--atas: {{ $atas }}%; --x: {{ $x }}; --ukuran: {{ $ukuran }}px; --tempo: {{ $tempo }}s; --jeda: {{ $jeda }}s; --r0: {{ $r0 }}deg; --r1: {{ $r1 }}deg; --hanyut: {{ $hanyut }}px">
            <svg viewBox="0 0 64 64" width="{{ $ukuran }}" height="{{ $ukuran }}" focusable="false">{!! $svg[$jenis] !!}</svg>
        </div>
    @endforeach
</div>
