@extends('layouts.site')

@php
    $interests = [
        'customer-support-remote' => 'Membantu orang dan menjawab pertanyaan',
        'virtual-assistant' => 'Mengatur jadwal, data, dan administrasi',
        'content-writer' => 'Menulis',
        'social-media-specialist' => 'Membuat konten media sosial',
        'graphic-designer' => 'Mendesain visual',
        'digital-marketer' => 'Iklan, promosi, dan angka penjualan',
        'data-analyst' => 'Mengolah data dan angka',
        'web-developer' => 'Coding dan membuat aplikasi',
    ];
    $interests = array_intersect_key($interests, $paths->pluck('title', 'slug')->all());
@endphp

@section('content')
    {{-- ============ PEMBUKA ============ --}}
    <section class="hero">
        <div class="wrap">
            <p class="label">{{ $site['tagline'] }} · 7 step</p>
            <h1>{{ $site['hero_title'] }}</h1>
            <p class="lead">{{ $site['hero_subtitle'] }}</p>

            {{-- Peta rute ringkas, gaya peta KRL/MRT --}}
            <nav class="metro" aria-label="Peta 7 step">
                @foreach ($steps as $step)
                    <a href="#step-{{ $step->number }}" class="station" style="{{ $step->style_vars }}">
                        <span class="station-dot mono">{{ $step->code }}</span>
                        <span class="station-name">{{ $step->label }}</span>
                        <i>{{ $step->title }}</i>
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    {{-- ============ ROADMAP ============ --}}
    <section class="roadmap">
        <div class="wrap">
            <ol class="road">
                @foreach ($steps as $step)
                    @php
                        $general = $step->activities->whereNull('learning_path_id');
                        $byPath = $step->activities->whereNotNull('learning_path_id')->groupBy(fn ($a) => $a->path?->slug);
                    @endphp
                    <li class="rstep" id="step-{{ $step->number }}" style="{{ $step->style_vars }}">
                        <div class="rstep-node" aria-hidden="true"><span class="mono">{{ $step->code }}</span></div>
                        <div class="rstep-body">
                            <p class="rstep-tag"><span class="mono">Step {{ $step->code }}</span>{{ $step->label }}</p>
                            <h2>{{ $step->title }}</h2>
                            <p class="rstep-goal"><b>Tujuan</b>{{ $step->goal }}</p>
                            @if ($step->description)<p class="rstep-desc">{{ $step->description }}</p>@endif

                            @if ($general->isNotEmpty())
                                <ol class="points">
                                    @foreach ($general as $point)
                                        <li>
                                            <h3>{{ $point->text }}</h3>
                                            @if ($point->body)<div class="prose">{!! $point->body_html !!}</div>@endif
                                        </li>
                                    @endforeach
                                </ol>
                            @endif

                            {{-- Tips khusus profesi (tab) --}}
                            @if ($byPath->isNotEmpty())
                                <div class="tool prof" data-prof>
                                    <h3>Khusus profesimu</h3>
                                    <div class="prof-tabs" role="tablist">
                                        @foreach ($paths as $p)
                                            @if ($byPath->has($p->slug))
                                                <button type="button" role="tab" class="prof-tab" data-tab="{{ $p->slug }}">{{ $p->title }}</button>
                                            @endif
                                        @endforeach
                                    </div>
                                    @foreach ($byPath as $slug => $items)
                                        <div class="prof-panel" data-panel="{{ $slug }}" role="tabpanel" hidden>
                                            @foreach ($items as $point)
                                                <h4>{{ $point->text }}</h4>
                                                @if ($point->body)<div class="prose">{!! $point->body_html !!}</div>@endif
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Alat khusus per step --}}
                            @if ($step->number === 1 && $interests)
                                <div class="tool" id="assessment">
                                    <h3>Remote Readiness Assessment</h3>
                                    <p class="muted">Enam pertanyaan, kurang dari dua menit. Hasilnya: saran profesi dan step mana yang sebaiknya kamu baca lebih dulu.</p>
                                    <form id="assess-form">
                                        <fieldset><legend>1. Pengalaman kerja (termasuk freelance & organisasi)</legend>
                                            <label><input type="radio" name="exp" value="0" required> Belum ada</label>
                                            <label><input type="radio" name="exp" value="1"> Kurang dari 1 tahun</label>
                                            <label><input type="radio" name="exp" value="2"> 1–3 tahun</label>
                                            <label><input type="radio" name="exp" value="3"> Lebih dari 3 tahun</label>
                                        </fieldset>
                                        <fieldset><legend>2. Bahasa Inggris</legend>
                                            <label><input type="radio" name="eng" value="0" required> Hanya paham sedikit</label>
                                            <label><input type="radio" name="eng" value="1"> Bisa membaca dan menulis sederhana</label>
                                            <label><input type="radio" name="eng" value="2"> Bisa bercakap dengan cukup lancar</label>
                                            <label><input type="radio" name="eng" value="3"> Lancar</label>
                                        </fieldset>
                                        <fieldset><legend>3. Laptop dan internet stabil</legend>
                                            <label><input type="radio" name="dev" value="1" required> Sudah punya</label>
                                            <label><input type="radio" name="dev" value="0"> Belum</label>
                                        </fieldset>
                                        <fieldset><legend>4. Waktu belajar per hari</legend>
                                            <label><input type="radio" name="time" value="0" required> Kurang dari 1 jam</label>
                                            <label><input type="radio" name="time" value="1"> 1–2 jam</label>
                                            <label><input type="radio" name="time" value="2"> Lebih dari 2 jam</label>
                                        </fieldset>
                                        <fieldset><legend>5. Kegiatan yang paling kamu nikmati</legend>
                                            @foreach ($interests as $slug => $label)
                                                <label><input type="radio" name="interest" value="{{ $slug }}" required> {{ $label }}</label>
                                            @endforeach
                                        </fieldset>
                                        <fieldset><legend>6. Skill di bidang itu sekarang</legend>
                                            <label><input type="radio" name="skill" value="0" required> Belum pernah mencoba</label>
                                            <label><input type="radio" name="skill" value="1"> Pernah belajar sendiri</label>
                                            <label><input type="radio" name="skill" value="2"> Pernah mengerjakan untuk orang lain</label>
                                        </fieldset>
                                        <button class="btn">Lihat hasil</button>
                                    </form>
                                    <div class="result" id="assess-result" hidden></div>
                                </div>
                            @endif

                            @if ($step->number === 2 && $paths->isNotEmpty())
                                <div class="tool">
                                    <h3>Bandingkan profesi</h3>
                                    <table class="table compare">
                                        <thead><tr><th>Profesi</th><th>Level</th><th>Lama belajar</th><th>Perkiraan penghasilan</th><th></th></tr></thead>
                                        <tbody>
                                            @foreach ($paths as $p)
                                                <tr>
                                                    <td><a href="{{ route('paths.show', $p) }}">{{ $p->title }}</a></td>
                                                    <td class="num" data-label="Level">{{ $p->difficulty_label }}</td>
                                                    <td class="num" data-label="Lama belajar">{{ $p->duration_text ?: '–' }}</td>
                                                    <td class="num" data-label="Penghasilan">{{ \Illuminate\Support\Str::after($p->salary_text ?? '–', 'Perkiraan ') }}</td>
                                                    <td><button type="button" class="btn btn--line btn--sm pick" data-pick="{{ $p->slug }}">Pilih</button></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <p class="muted" style="font-size:.84rem;margin:10px 0 0">Profesi yang kamu pilih akan dibuka otomatis di bagian "Khusus profesimu" pada step 3 sampai 5.</p>
                                </div>
                            @endif

                            @if ($step->number === 6 && $vacancies->isNotEmpty())
                                <div class="tool">
                                    <h3>Loker remote terbaru <span class="mono muted">· {{ $openCount }} terbuka</span></h3>
                                    <div class="jobs">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                                    <p style="margin:14px 0 0"><a href="{{ route('vacancies.index') }}">Lihat semua loker</a> · <a href="{{ route('scam-check') }}">Cek loker palsu</a></p>
                                </div>
                            @endif

                            @if ($step->materials)
                                <details class="materials">
                                    <summary>Materi & resource</summary>
                                    <div class="prose">{!! $step->materials_html !!}</div>
                                </details>
                            @endif

                            <div class="output"><span class="label">Hasil step ini</span><b>{{ $step->output }}</b></div>

                            @if ($step->products->isNotEmpty())
                                <div class="lapak">
                                    <p class="label">Lapak · bahan siap pakai untuk step ini</p>
                                    @foreach ($step->products as $product)
                                        <div class="lapak-item">
                                            <div>
                                                <a href="{{ route('products.show', $product) }}" class="lapak-name">{{ $product->name }}</a>
                                                @if ($product->tagline)<span>{{ $product->tagline }}</span>@endif
                                            </div>
                                            <div class="lapak-buy">
                                                @include('partials.price')
                                                <a href="{{ route('products.buy', $product) }}" class="btn btn--sm" target="_blank" rel="noopener">{{ $product->price > 0 ? 'Beli' : 'Ambil' }} ↗</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (! $loop->last)
                                <a href="#step-{{ $step->number + 1 }}" class="next-step">Lanjut ke step {{ str_pad($step->number + 1, 2, '0', STR_PAD_LEFT) }} ↓</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="head"><h2>Dari yang sudah sampai</h2></div>
                <div class="quotes">
                    @foreach ($testimonials as $t)
                        <figure class="quote">
                            <blockquote>{{ $t->quote }}</blockquote>
                            <figcaption>
                                @if ($t->photo_url)<img src="{{ $t->photo_url }}" alt="" class="avatar">@else<span class="avatar">{{ $t->initials }}</span>@endif
                                <span><b>{{ $t->name }}</b>{{ $t->outcome }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($site['founder_note'])
        <section class="section section--white">
            <div class="wrap letter">
                <p class="label">Kenapa situs ini dibuat</p>
                @foreach (preg_split('/\R{2,}/', trim($site['founder_note'])) as $para)<p>{{ $para }}</p>@endforeach
                @if ($site['founder_name'])<p class="letter-sign"><b>{{ $site['founder_name'] }}</b>{{ $site['founder_role'] }}</p>@endif
            </div>
        </section>
    @endif

    <section class="section">
        <div class="wrap">@include('partials.join')</div>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var KEY = 'jalur-remote-profesi';
    var PATHS = @json($paths->pluck('title', 'slug'));
    var chosen = '';
    try { chosen = localStorage.getItem(KEY) || ''; } catch (e) {}

    // Tab "Khusus profesimu": buka profesi pilihan, atau tab pertama.
    function showTabs() {
        document.querySelectorAll('[data-prof]').forEach(function (box) {
            var tabs = box.querySelectorAll('[data-tab]');
            var active = box.querySelector('[data-tab="' + chosen + '"]') ? chosen : (tabs[0] && tabs[0].dataset.tab);
            tabs.forEach(function (t) { t.setAttribute('aria-selected', t.dataset.tab === active ? 'true' : 'false'); });
            box.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== active; });
        });
    }
    function choose(slug) {
        chosen = slug;
        try { localStorage.setItem(KEY, slug); } catch (e) {}
        showTabs();
    }
    document.querySelectorAll('[data-tab]').forEach(function (t) {
        t.addEventListener('click', function () { choose(t.dataset.tab); });
    });
    document.querySelectorAll('[data-pick]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            choose(btn.dataset.pick);
            document.querySelectorAll('[data-pick]').forEach(function (b) { b.textContent = 'Pilih'; });
            btn.textContent = 'Dipilih ✓';
        });
    });
    showTabs();

    // Remote Readiness Assessment (step 1)
    var form = document.getElementById('assess-form');
    if (form) form.addEventListener('submit', function (e) {
        e.preventDefault();
        var v = function (n) { var el = form.querySelector('[name="' + n + '"]:checked'); return el ? el.value : null; };
        var exp = +v('exp'), eng = +v('eng'), dev = +v('dev'), time = +v('time'), skill = +v('skill'), interest = v('interest');
        var score = Math.round((exp / 3 * 20) + (eng / 3 * 25) + (dev * 15) + (time / 2 * 15) + (skill / 2 * 25));
        var start = 2, why = 'Baca step 2 untuk memastikan profesi pilihanmu.';
        if (skill === 2 && eng >= 2) { start = 5; why = 'Kamu sudah punya skill dan bahasa Inggris yang cukup. Fokus menyiapkan lamaran.'; }
        else if (skill >= 1) { start = 3; why = 'Kamu sudah punya dasar. Perkuat skill intinya lalu bangun portofolio.'; }
        var notes = [];
        if (!dev) notes.push('Siapkan laptop dan koneksi internet yang stabil. Ini syarat hampir semua pekerjaan remote.');
        if (eng <= 1) notes.push('Sisihkan waktu khusus untuk bahasa Inggris tertulis. Banyak posisi pemula di perusahaan Indonesia tidak mewajibkannya, jadi kamu tetap bisa mulai.');
        if (time === 0) notes.push('Dengan waktu kurang dari satu jam per hari, targetkan dua sampai tiga bulan sampai siap melamar.');
        var name = PATHS[interest] || '';
        var out = document.getElementById('assess-result');
        out.hidden = false;
        out.innerHTML = '';
        var h = document.createElement('p'); h.innerHTML = '<span class="mono">Kesiapan ' + score + '/100</span>'; out.appendChild(h);
        if (name) { var p = document.createElement('p'); p.textContent = 'Profesi yang paling cocok untuk dicoba: ' + name + '.'; p.style.fontWeight = '700'; out.appendChild(p); choose(interest); }
        var s = document.createElement('p'); s.textContent = 'Saran: lanjut ke Step 0' + start + '. ' + why; out.appendChild(s);
        notes.forEach(function (n) { var q = document.createElement('p'); q.className = 'muted'; q.textContent = n; out.appendChild(q); });
        var go = document.createElement('a'); go.href = '#step-' + start; go.className = 'btn btn--sm'; go.textContent = 'Ke Step 0' + start + ' ↓';
        var row = document.createElement('p'); row.appendChild(go); out.appendChild(row);
    });
})();
</script>
@endpush
