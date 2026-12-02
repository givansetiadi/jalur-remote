@extends('layouts.site')

@php
    $totalGeneral = $steps->sum(fn ($s) => $s->activities->whereNull('learning_path_id')->count());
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
        <div class="wrap hero-grid">
            <div>
                <p class="label">{{ $site['tagline'] }} · 7 step</p>
                <h1>{{ $site['hero_title'] }}</h1>
                <p class="lead">{{ $site['hero_subtitle'] }}</p>
            </div>

            <div class="panel" id="panel">
                <label class="panel-field">
                    <span class="label">Profesi yang kamu tuju</span>
                    <select id="profession">
                        <option value="">Belum tahu, bantu saya pilih</option>
                        @foreach ($paths as $p)<option value="{{ $p->slug }}">{{ $p->title }}</option>@endforeach
                    </select>
                </label>
                <div class="panel-progress">
                    <div class="bar"><span id="bar-total"></span></div>
                    <p class="mono"><b id="done-total">0</b> dari <b id="all-total">{{ $totalGeneral }}</b> aktivitas · <b id="pct-total">0%</b></p>
                </div>
                <p class="panel-note">Progres tersimpan di browser ini. <button type="button" class="linkish" id="reset">Mulai ulang</button></p>
            </div>
        </div>

        {{-- Peta rute ringkas, gaya peta KRL/MRT --}}
        <div class="wrap">
            <nav class="metro" aria-label="Peta 7 step">
                @foreach ($steps as $step)
                    <a href="#step-{{ $step->number }}" class="station" style="{{ $step->style_vars }}" data-index="{{ $step->number }}">
                        <span class="station-dot mono">{{ $step->code }}</span>
                        <span class="station-name">{{ $step->label }}</span>
                        <i class="mono" data-index-count="{{ $step->number }}"></i>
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
                    <li class="rstep" id="step-{{ $step->number }}" data-step="{{ $step->number }}" style="{{ $step->style_vars }}">
                        <div class="rstep-node" aria-hidden="true"><span class="mono">{{ $step->code }}</span></div>
                        <div class="rstep-body">
                            <p class="rstep-tag"><span class="mono">Step {{ $step->code }}</span>{{ $step->label }}</p>
                            <h2>{{ $step->title }}</h2>
                            <p class="rstep-goal"><b>Tujuan</b>{{ $step->goal }}</p>
                            @if ($step->description)<p class="rstep-desc">{{ $step->description }}</p>@endif

                            <div class="acts-head">
                                <h3>Aktivitas</h3>
                                <span class="mono" data-step-count="{{ $step->number }}"></span>
                            </div>
                            <ul class="acts">
                                @foreach ($step->activities as $act)
                                    <li class="act" data-key="{{ $act->key_code }}" data-path="{{ $act->path?->slug }}" @if ($act->learning_path_id) hidden @endif>
                                        <label>
                                            <input type="checkbox" class="act-done">
                                            <span>{{ $act->text }}@if ($act->path)<em class="mono">{{ $act->path->title }}</em>@endif</span>
                                        </label>
                                        <button type="button" class="act-skip" title="Tandai sudah dikuasai">Sudah bisa</button>
                                    </li>
                                @endforeach
                            </ul>
                            <button type="button" class="linkish skip-step" data-skip-step="{{ $step->number }}">Saya sudah menguasai step ini, lewati semua</button>

                            {{-- Alat khusus per step --}}
                            @if ($step->number === 1 && $interests)
                                <div class="tool" id="assessment">
                                    <h3>Remote Readiness Assessment</h3>
                                    <p class="muted">Enam pertanyaan, kurang dari dua menit. Hasilnya: saran profesi dan step mana yang sebaiknya kamu mulai.</p>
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
                                                    <td><a href="{{ route('paths.show', $p) }}">{{ $p->title }}</a><span class="sub">{{ $p->summary }}</span></td>
                                                    <td class="num" data-label="Level">{{ $p->difficulty_label }}</td>
                                                    <td class="num" data-label="Lama belajar">{{ $p->duration_text ?: '–' }}</td>
                                                    <td class="num" data-label="Penghasilan">{{ \Illuminate\Support\Str::after($p->salary_text ?? '–', 'Perkiraan ') }}</td>
                                                    <td><button type="button" class="btn btn--line btn--sm pick" data-pick="{{ $p->slug }}">Pilih</button></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if ($step->number === 5)
                                <div class="tool" id="ready">
                                    <h3>Cek kesiapan melamar</h3>
                                    <p class="muted">Jawab jujur. Kalau semuanya "ya", kamu siap masuk step 6.</p>
                                    @foreach ([
                                        'CV-ku satu sampai dua halaman, berbahasa Inggris, tanpa tabel dan foto',
                                        'Aku punya link portofolio yang bisa dibuka siapa saja',
                                        'Profil LinkedIn-ku sudah lengkap dan sesuai CV',
                                        'Aku bisa memperkenalkan diri satu menit dalam bahasa Inggris',
                                        'Aku tahu kisaran gaji atau tarif yang akan kuminta',
                                        'Aku punya daftar minimal 10 loker atau klien incaran',
                                    ] as $q)
                                        <label class="yes"><input type="checkbox" class="ready-q"> {{ $q }}</label>
                                    @endforeach
                                    <p class="result" id="ready-result"></p>
                                </div>
                            @endif

                            @if ($step->number === 6 && $vacancies->isNotEmpty())
                                <div class="tool">
                                    <h3>Loker remote terbaru <span class="mono muted">· {{ $openCount }} terbuka</span></h3>
                                    <div class="jobs">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                                    <p style="margin-top:14px"><a href="{{ route('vacancies.index') }}">Lihat semua loker</a> · <a href="{{ route('scam-check') }}">Cek loker palsu</a></p>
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
    var KEY = 'jalur-remote-roadmap-v1';
    var PATHS = @json($paths->pluck('title', 'slug'));
    var state = { profession: '', done: {}, skip: {} };
    try { state = Object.assign(state, JSON.parse(localStorage.getItem(KEY) || '{}')); } catch (e) {}
    function save() { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (e) {} }

    var select = document.getElementById('profession');
    var acts = Array.prototype.slice.call(document.querySelectorAll('.act'));

    function visible(li) { return !li.dataset.path || li.dataset.path === state.profession; }

    // Notifikasi kecil saat sebuah step baru saja selesai (bukan saat halaman dimuat).
    var ready = false, toastTimer;
    var toast = document.createElement('div');
    toast.className = 'toast'; toast.setAttribute('role', 'status');
    document.body.appendChild(toast);
    function celebrate(el) {
        var next = document.getElementById('step-' + (+el.dataset.step + 1));
        toast.style.cssText = el.getAttribute('style') || '';
        toast.innerHTML = '';
        var b = document.createElement('b');
        b.textContent = 'Step 0' + el.dataset.step + ' selesai';
        toast.appendChild(b);
        if (next) {
            var a = document.createElement('a');
            a.href = '#' + next.id; a.textContent = 'Lanjut ke step 0' + next.dataset.step + ' →';
            toast.appendChild(a);
        } else {
            toast.appendChild(document.createTextNode(' Semua step tuntas. Selamat!'));
        }
        toast.classList.add('is-on');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.remove('is-on'); }, 5000);
    }

    function render() {
        select.value = PATHS[state.profession] ? state.profession : '';
        var total = 0, totalDone = 0, perStep = {};
        acts.forEach(function (li) {
            var show = visible(li);
            li.hidden = !show;
            var k = li.dataset.key, done = !!state.done[k], skip = !!state.skip[k];
            li.querySelector('.act-done').checked = done;
            li.classList.toggle('is-done', done);
            li.classList.toggle('is-skip', skip && !done);
            li.querySelector('.act-skip').textContent = skip && !done ? 'Batal lewati' : 'Sudah bisa';
            if (!show) return;
            var s = li.closest('.rstep').dataset.step;
            perStep[s] = perStep[s] || [0, 0];
            perStep[s][1]++; total++;
            if (done || skip) { perStep[s][0]++; totalDone++; }
        });
        document.querySelectorAll('.rstep').forEach(function (el) {
            var c = perStep[el.dataset.step] || [0, 0];
            var complete = c[1] > 0 && c[0] === c[1];
            if (complete && !el.classList.contains('is-complete') && ready) celebrate(el);
            el.style.setProperty('--p', c[1] ? Math.round(c[0] / c[1] * 100) : 0);
            el.classList.toggle('is-complete', complete);
            el.querySelector('[data-step-count]').textContent = c[0] + '/' + c[1] + ' selesai';
            var idx = document.querySelector('[data-index-count="' + el.dataset.step + '"]');
            if (idx) idx.textContent = complete ? 'selesai' : c[0] + '/' + c[1];
            var link = document.querySelector('[data-index="' + el.dataset.step + '"]');
            if (link) link.classList.toggle('is-complete', complete);
        });
        var pct = total ? Math.round(totalDone / total * 100) : 0;
        document.getElementById('done-total').textContent = totalDone;
        document.getElementById('all-total').textContent = total;
        document.getElementById('pct-total').textContent = pct + '%';
        document.getElementById('bar-total').style.width = pct + '%';
    }

    acts.forEach(function (li) {
        var k = li.dataset.key;
        li.querySelector('.act-done').addEventListener('change', function (e) {
            if (e.target.checked) { state.done[k] = 1; } else { delete state.done[k]; }
            save(); render();
        });
        li.querySelector('.act-skip').addEventListener('click', function () {
            if (state.skip[k]) { delete state.skip[k]; } else { state.skip[k] = 1; delete state.done[k]; }
            save(); render();
        });
    });

    document.querySelectorAll('[data-skip-step]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#step-' + btn.dataset.skipStep + ' .act').forEach(function (li) {
                if (visible(li) && !state.done[li.dataset.key]) state.skip[li.dataset.key] = 1;
            });
            save(); render();
        });
    });

    function setProfession(slug) { state.profession = slug; save(); render(); }
    select.addEventListener('change', function () { setProfession(select.value); });
    document.querySelectorAll('[data-pick]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setProfession(btn.dataset.pick);
            var step2 = document.querySelectorAll('#step-2 .act');
            if (step2.length) { state.done[step2[step2.length - 1].dataset.key] = 1; save(); render(); }
            btn.textContent = 'Dipilih';
        });
    });

    document.getElementById('reset').addEventListener('click', function () {
        if (!confirm('Hapus semua progres di browser ini?')) return;
        state = { profession: '', done: {}, skip: {} }; save(); render();
    });

    // Remote Readiness Assessment (step 1)
    var form = document.getElementById('assess-form');
    if (form) form.addEventListener('submit', function (e) {
        e.preventDefault();
        var v = function (n) { var el = form.querySelector('[name="' + n + '"]:checked'); return el ? el.value : null; };
        var exp = +v('exp'), eng = +v('eng'), dev = +v('dev'), time = +v('time'), skill = +v('skill'), interest = v('interest');
        var score = Math.round((exp / 3 * 20) + (eng / 3 * 25) + (dev * 15) + (time / 2 * 15) + (skill / 2 * 25));
        var start = 2, why = 'Mulai dengan memastikan profesi pilihanmu di step 2.';
        if (skill === 2 && eng >= 2) { start = 5; why = 'Kamu sudah punya skill dan bahasa Inggris yang cukup. Fokus menyiapkan lamaran.'; }
        else if (skill >= 1) { start = 3; why = 'Kamu sudah punya dasar. Perkuat skill intinya lalu bangun portofolio.'; }
        var notes = [];
        if (!dev) notes.push('Siapkan laptop dan koneksi internet yang stabil. Ini syarat hampir semua pekerjaan remote.');
        if (eng <= 1) notes.push('Sisihkan waktu khusus untuk bahasa Inggris tertulis. Banyak posisi pemula di perusahaan Indonesia tidak mewajibkannya, jadi kamu tetap bisa mulai.');
        if (time === 0) notes.push('Dengan waktu kurang dari satu jam per hari, targetkan 2–3 bulan untuk sampai siap melamar.');
        var name = PATHS[interest] || '';
        var out = document.getElementById('assess-result');
        out.hidden = false;
        out.innerHTML = '';
        var h = document.createElement('p'); h.innerHTML = '<span class="mono">Kesiapan ' + score + '/100</span>'; out.appendChild(h);
        if (name) { var p = document.createElement('p'); p.textContent = 'Profesi yang paling cocok untuk dicoba: ' + name + '.'; p.style.fontWeight = '700'; out.appendChild(p); }
        var s = document.createElement('p'); s.textContent = 'Saran: mulai dari Step 0' + start + '. ' + why; out.appendChild(s);
        notes.forEach(function (n) { var q = document.createElement('p'); q.className = 'muted'; q.textContent = n; out.appendChild(q); });
        var row = document.createElement('p');
        if (name) {
            var b = document.createElement('button'); b.type = 'button'; b.className = 'btn btn--sm'; b.textContent = 'Pakai ' + name;
            b.addEventListener('click', function () { setProfession(interest); b.textContent = 'Profesi disimpan'; });
            row.appendChild(b); row.appendChild(document.createTextNode(' '));
        }
        var go = document.createElement('a'); go.href = '#step-' + start; go.textContent = 'Lompat ke Step 0' + start; row.appendChild(go);
        out.appendChild(row);
        var first = document.querySelector('#step-1 .act');
        if (first) { state.done[first.dataset.key] = 1; save(); render(); }
    });

    // Cek kesiapan melamar (step 5)
    var readyQs = document.querySelectorAll('.ready-q');
    function readyRender() {
        var yes = 0; readyQs.forEach(function (q) { if (q.checked) yes++; });
        var r = document.getElementById('ready-result');
        if (!r) return;
        r.textContent = yes === readyQs.length ? 'Siap. Lanjut ke step 6 dan mulai kirim lamaran.'
            : yes + ' dari ' + readyQs.length + ' terpenuhi. Lengkapi yang belum dicentang sebelum mulai melamar.';
    }
    readyQs.forEach(function (q) { q.addEventListener('change', readyRender); });
    readyRender();

    render();
    ready = true;
})();
</script>
@endpush
