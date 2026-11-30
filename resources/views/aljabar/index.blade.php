@php
    $val = fn ($k, $d = '') => $in[$k] ?? old($k, $d);
    $opAktif = $val('operasi', 'det_kof_baris');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator Aljabar Linear</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Chewy&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --paper:#fbf6cf; --grid:#e3e6b5; --blue:#2f86d6; --blue-d:#1f5fa8; --cream:#fffbe6;
            --pink:#ff6fae; --pink-l:#ffd3e6; --orange:#ff9b52; --yellow:#ffd93d; --mint:#a8e6a1; --ink:#26304a;
        }
        * { box-sizing: border-box; }
        body {
            margin:0; color:var(--ink); font-family:'Fredoka', system-ui, sans-serif; line-height:1.5;
            background-color:var(--paper);
            background-image: linear-gradient(var(--grid) 1px, transparent 1px), linear-gradient(90deg, var(--grid) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .bunting { 
            display:flex; justify-content:space-around; overflow:hidden; height:46px; margin-top:-6px; }
        .bunting i { 
            width:0; height:0; border-left:22px solid transparent; border-right:22px solid transparent; border-top:38px solid var(--mint); transform:rotate(calc(var(--r) * 1deg)); transform-origin:top center; }
        .bunting i:nth-child(3n+2) { 
            border-top-color:var(--orange); }
        .bunting i:nth-child(3n) { 
            border-top-color:var(--pink); }
        main { 
            max-width:1000px; margin:0 auto; padding:8px 16px 70px; }

        .hero { 
            position:relative; background:var(--blue); border-radius:10px; padding:34px 20px 40px; margin:8px 0 26px; text-align:center;
            box-shadow:6px 6px 0 var(--blue-d); background-image: radial-gradient(rgba(255,255,255,.18) 1.5px, transparent 1.6px); background-size:14px 14px; }
        .hero h1 { 
            font-family:'Chewy','Fredoka',cursive; font-weight:400; margin:0; font-size:clamp(2.6rem, 9vw, 5rem); line-height:1;
            color:var(--blue); -webkit-text-stroke:12px var(--cream); paint-order:stroke fill; transform:rotate(-2deg); letter-spacing:2px; }
        .hero p { 
            color:var(--cream); margin:14px 0 0; font-weight:500; }
        .tag { 
            position:absolute; font-weight:600; padding:3px 12px; border-radius:20px; font-size:.9rem; }
        .t1 { 
            top:14px; left:16px; background:var(--pink-l); color:#c2306f; transform:rotate(-8deg); border:2px dashed var(--pink); }
        .t2 { 
            bottom:14px; right:18px; background:var(--yellow); color:#7a5a00; transform:rotate(6deg); border:2px solid #7a5a00; }
        .t3 { 
            top:16px; right:22px; color:var(--orange); background:var(--cream); border:2px solid var(--orange); border-radius:4px; font-size:1.3rem; transform:rotate(3deg); }
        .t3::before, .t3::after { 
            content:''; position:absolute; width:8px; height:8px; background:var(--pink); }
        .t3::before { 
            top:-5px; left:-5px; } .t3::after { bottom:-5px; right:-5px; }
        .star { 
            position:absolute; width:34px; height:34px; background:var(--yellow); clip-path:polygon(50% 0,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%); }
        .s1 { 
            bottom:18px; left:24px; } .s2 { top:46%; right:-4px; width:22px; height:22px; background:var(--pink-l); }

        .card { 
            background:var(--cream); border:3px solid var(--ink); border-radius:16px; padding:18px; margin-bottom:20px; box-shadow:6px 6px 0 var(--pink); }
        .card.hasil { 
            box-shadow:6px 6px 0 var(--yellow); background:#fff; }
        h2, h3 { 
            margin:0 0 8px; }
        label, .lab { 
            display:block; font-weight:600; margin:10px 0 6px; }
        select, input[type=number], input.k { 
            width:100%; padding:9px 12px; border:3px solid var(--ink); border-radius:12px; background:#fff; color:var(--ink); font:inherit; }
        .row {
             display:grid; grid-template-columns:1fr 1fr; gap:18px; } @media (max-width:700px){ .row { grid-template-columns:1fr; } }
        .hint { 
            color:#6a7190; font-size:.85rem; font-weight:400; }

        .box { 
            background:#fff; border:3px dashed var(--blue); border-radius:14px; padding:12px; }
        .box h3 { 
            color:var(--blue-d); }
        .size { 
            display:flex; flex-wrap:wrap; gap:6px; align-items:center; margin-bottom:30px; font-weight:500; }
        .size input { 
            width:56px; padding:4px 6px; text-align:center; border:2px solid var(--ink); border-radius:8px; font:inherit; }
        .chip { 
            border:2px solid var(--ink); background:var(--mint); color:var(--ink); border-radius:20px; padding:2px 10px; margin:0; font:inherit; font-size:.85rem; cursor:pointer; box-shadow:2px 2px 0 var(--ink); }
        .chip:hover { 
            background:var(--yellow); }
        .grid { 
            display:inline-grid; gap:6px; padding:8px 14px; border-left:4px solid var(--ink); border-right:4px solid var(--ink); border-radius:10px; max-width:100%; overflow-x:auto; }
        .grid input { 
            width:62px; height:46px; text-align:center; border:3px solid var(--ink); border-radius:10px; background:var(--cream); font:600 1.05rem 'Fredoka', sans-serif; color:var(--ink); }
        .grid input:focus { 
            outline:none; background:var(--pink-l); border-color:var(--pink); }

        button.go { 
            margin-top:16px; background:var(--pink); color:#fff; border:3px solid var(--ink); padding:11px 28px; border-radius:30px; font:600 1.1rem 'Fredoka'; cursor:pointer; box-shadow:4px 4px 0 var(--ink); }
        button.go:active { 
            transform:translate(3px,3px); box-shadow:1px 1px 0 var(--ink); }
        .err { 
            background:#ffe3e0; border-color:#c2362b; color:#8a1f16; box-shadow:6px 6px 0 #c2362b; font-weight:500; }

        .lbl { 
            display:inline-block; background:var(--blue); color:#fff; font-weight:600; padding:1px 12px; border-radius:20px; margin:6px 0; }
        .mat { 
            border-collapse:collapse; margin:6px 0; border-left:3px solid var(--ink); border-right:3px solid var(--ink); border-radius:6px; }
        .mat td { 
            padding:4px 14px; text-align:center; font-family:ui-monospace, monospace; font-weight:600; }
        .mat td.sep { 
            border-right:2px dashed var(--pink); }
        .hasil pre { 
            margin:4px 0 8px; font:600 1.1rem 'Fredoka'; white-space:pre-wrap; }
        .step { 
            border-left:6px solid var(--mint); background:#fff; border-radius:0 12px 12px 0; padding:8px 12px; margin:10px 0; }
        .step:nth-child(3n+2) { border-left-color:var(--orange); } .step:nth-child(3n) { border-left-color:var(--pink); }
        .step .t { 
            white-space:pre-line; }
        .x { 
            overflow-x:auto; }
        .hide { 
            display:none; }
    </style>
</head>
<body>
<div class="bunting">@for ($i = 0; $i < 16; $i++)<i style="--r: {{ ($i % 2 ? 4 : -4) }}"></i>@endfor</div>
<main>
    <header class="hero">
        <span class="tag t1">matriks</span><span class="tag t3">2026</span><span class="tag t2">linear algebra</span>
        <span class="star s1"></span><span class="star s2"></span>
        <h1>Aljabar Linear</h1>
    </header>

    @if ($errors->any())
        <div class="card err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('hitung') }}" class="card" id="form">
        @csrf
        <label for="operasi">Pilih operasi</label>
        <select name="operasi" id="operasi">
            @foreach (\App\Services\LinearAlgebra::OPERASI as $grup => $ops)
                <optgroup label="{{ $grup }}">
                    @foreach ($ops as $kode => $nama)
                        <option value="{{ $kode }}" @selected($opAktif === $kode)>{{ $nama }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>

        <div class="row" style="margin-top:14px">
            <div class="box">
                <h3>Matriks A</h3>
                <div class="size" data-for="a">
                    <input type="number" min="1" max="3" class="r"> ×
                    <input type="number" min="1" max="3" class="c">
                    <button type="button" class="chip" data-s="2">2×2</button>
                    <button type="button" class="chip" data-s="3">3×3</button>
                </div>
                <div id="grid-a" class="grid"></div>
                <input type="hidden" name="a" id="a" value="{{ $val('a', "2 -1 0\n1 3 2\n0 1 4") }}">
            </div>
            <div class="box need-b">
                <h3 id="judul-b">Matriks B</h3>
                <div class="size" data-for="b">
                    <input type="number" min="1" max="3" class="r"> ×
                    <input type="number" min="1" max="3" class="c">
                    <button type="button" class="chip" data-s="2">2×2</button>
                    <button type="button" class="chip" data-s="3">3×3</button>
                </div>
                <div id="grid-b" class="grid"></div>
                <input type="hidden" name="b" id="b" value="{{ $val('b', "1 0 2\n0 1 1\n3 0 1") }}">
            </div>
        </div>

        <div class="row">
            <div class="need-k">
                <label for="k">Nilai k</label>
                <input class="k" name="k" id="k" value="{{ $val('k', '2') }}">
            </div>
            <div class="need-idx">
                <label for="indeks">Ekspansi sepanjang baris/kolom ke-</label>
                <input type="number" min="1" name="indeks" id="indeks" value="{{ $val('indeks', 1) }}">
            </div>
        </div>
        <div class="hint" style="margin-top:8px">Boleh isi bilangan bulat, pecahan (1/2), atau desimal (0.5).</div>
        <button type="submit" class="go">Hitung</button>
    </form>

    @if ($hasil)
        <div class="card hasil">
            <h2>{{ $hasil['judul'] }} — Hasil</h2>
            @foreach ($hasil['hasil'] as $h)
                <div class="lbl">{{ $h['label'] }}</div>
                @if ($h['m'])
                    <div class="x">@include('aljabar.matriks', ['m' => $h['m']])</div>
                @else
                    <pre>{{ $h['teks'] }}</pre>
                @endif
            @endforeach
        </div>

        <div class="card">
            <h3>Langkah pengerjaan</h3>
            @foreach ($hasil['steps'] as $i => $s)
                <div class="step">
                    <div class="t"><strong>{{ $i + 1 }}.</strong> {{ $s['t'] }}</div>
                    @if ($s['m'])
                        <div class="x">@include('aljabar.matriks', ['m' => $s['m'], 'split' => $s['split']])</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</main>

<script>
    const butuhB = @json(\App\Services\LinearAlgebra::BUTUH_B);
    const butuhK = @json(\App\Services\LinearAlgebra::BUTUH_K);
    const butuhIdx = @json(\App\Services\LinearAlgebra::BUTUH_INDEKS);
    const sel = document.getElementById('operasi');

    const data = {};
    const parse = t => t.trim().split(/\r?\n/).filter(l => l.trim() !== '').map(l => l.trim().split(/[\s,;]+/));

    function dim(id) {
        const box = document.querySelector(`.size[data-for="${id}"]`);
        return [box.querySelector('.r'), box.querySelector('.c')];
    }
    function render(id) {
        const [R, C] = dim(id);
        const r = Math.min(3, Math.max(1, +R.value || 1)), c = Math.min(3, Math.max(1, +C.value || 1));
        R.value = r; C.value = c;
        const g = document.getElementById('grid-' + id);
        g.style.gridTemplateColumns = `repeat(${c}, auto)`;
        g.innerHTML = '';
        for (let i = 0; i < r; i++) for (let j = 0; j < c; j++) {
            const inp = document.createElement('input');
            inp.type = 'text'; inp.autocomplete = 'off';
            inp.value = (data[id][i] && data[id][i][j] !== undefined) ? data[id][i][j] : '0';
            inp.addEventListener('focus', () => inp.select());
            inp.addEventListener('input', () => { (data[id][i] ??= [])[j] = inp.value; });
            g.appendChild(inp);
            (data[id][i] ??= [])[j] = inp.value;
        }
    }
    function serialize(id) {
        const [R, C] = dim(id);
        const r = +R.value, c = +C.value;
        const g = document.getElementById('grid-' + id).querySelectorAll('input');
        const rows = [];
        for (let i = 0; i < r; i++) {
            const row = [];
            for (let j = 0; j < c; j++) row.push((g[i * c + j].value.trim() || '0').replace(/\s+/g, ''));
            rows.push(row.join(' '));
        }
        document.getElementById(id).value = rows.join('\n');
    }
    function setSize(id, r, c) {
        const [R, C] = dim(id);
        if (r !== null) R.value = r;
        if (c !== null) C.value = c;
        render(id);
    }
    function sinkron() {
        const v = sel.value;
        const [Ar, Ac] = dim('a').map(e => +e.value);
        if (v === 'tambah' || v === 'kurang') setSize('b', Ar, Ac);
        if (v === 'kali') setSize('b', Ac, null);
        if (v === 'spl_cramer') setSize('b', Ar, 1);
    }
    function atur() {
        const v = sel.value;
        document.querySelectorAll('.need-b').forEach(e => e.classList.toggle('hide', !butuhB.includes(v)));
        document.querySelectorAll('.need-k').forEach(e => e.classList.toggle('hide', !butuhK.includes(v)));
        document.querySelectorAll('.need-idx').forEach(e => e.classList.toggle('hide', !butuhIdx.includes(v)));
        document.getElementById('judul-b').textContent = v.startsWith('spl') ? 'Vektor b (konstanta)' : 'Matriks B';
    }

    ['a', 'b'].forEach(id => {
        const m = parse(document.getElementById(id).value || '0');
        data[id] = m;
        setSize(id, m.length, m[0].length);
        const box = document.querySelector(`.size[data-for="${id}"]`);
        box.querySelectorAll('input').forEach(e => e.addEventListener('change', () => { render(id); if (id === 'a') sinkron(); }));
        box.querySelectorAll('.chip').forEach(b => b.addEventListener('click', () => {
            setSize(id, +b.dataset.s, +b.dataset.s); if (id === 'a') sinkron();
        }));
    });
    sel.addEventListener('change', () => { atur(); sinkron(); });
    document.getElementById('form').addEventListener('submit', () => { serialize('a'); serialize('b'); });
    atur();
</script>
</body>
</html>
