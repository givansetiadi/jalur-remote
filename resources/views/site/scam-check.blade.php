@extends('layouts.site')

@section('title', 'Cek Loker Palsu')
@section('description', 'Sepuluh pertanyaan singkat untuk mengecek apakah loker kerja dari rumah (WFH) yang kamu temukan berisiko penipuan.')

@php
    // [bobot, judul, penjelasan]. Bobot 3 = fatal, 2 = bahaya, 1 = waspada.
    $signs = [
        [3, 'Diminta membayar sesuatu', 'Biaya pendaftaran, pelatihan, seragam, deposit, atau "aktivasi akun".'],
        [3, 'Tugasnya like, subscribe, rating, atau "isi saldo"', 'Modus tugas berbayar: awalnya dibayar kecil, lalu diminta top-up.'],
        [3, 'Diminta data sensitif di awal', 'PIN, OTP, foto KTP sambil selfie, atau login rekening sebelum ada kontrak.'],
        [2, 'Gaji tidak masuk akal', 'Contoh: Rp500 ribu per hari untuk kerja satu jam tanpa keahlian.'],
        [2, 'Dihubungi duluan oleh nomor asing', 'Lewat WhatsApp atau Telegram, padahal kamu tidak pernah melamar.'],
        [2, 'Tidak ada interview sama sekali', 'Langsung "diterima" tanpa ditanya soal kemampuan atau pengalaman.'],
        [1, 'Perusahaannya tidak bisa dilacak', 'Tidak ada situs resmi, LinkedIn, atau alamat yang jelas.'],
        [1, 'Rekruter memakai email gratisan', 'Perusahaan resmi biasanya memakai domain sendiri (nama@perusahaan.com).'],
        [1, 'Kamu didesak cepat memutuskan', '"Slot tinggal dua orang, putuskan dalam satu jam!"'],
        [1, 'Deskripsi pekerjaannya kabur', 'Hanya "kerja santai dari HP", tanpa penjelasan tugas yang jelas.'],
    ];
    $groups = [
        3 => ['Tanda fatal', 'Satu saja sudah cukup untuk berhenti.'],
        2 => ['Tanda bahaya', 'Sering muncul di loker penipuan.'],
        1 => ['Perlu diwaspadai', 'Belum tentu penipuan, tapi cek lebih dulu.'],
    ];
    $steps = [
        ['Hentikan komunikasi', 'Jangan transfer uang lagi, sekecil apa pun.'],
        ['Simpan bukti', 'Tangkapan layar chat, nomor rekening, dan bukti transfer.'],
        ['Hubungi bank', 'Minta pemblokiran rekening tujuan secepatnya.'],
        ['Lapor ke IASC OJK', 'Kalau sudah transfer, lapor di iasc.ojk.go.id. Makin cepat, makin besar peluang dana bisa diblokir.'],
        ['Laporkan pelaku', 'Nomor rekening pelaku ke cekrekening.id, kasusnya ke patrolisiber.id.'],
        ['Amankan akun', 'Ganti password dan aktifkan verifikasi dua langkah.'],
    ];
@endphp

@section('content')
    <section class="scam-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 06</p>
            <div class="scam-title">
                <span class="scam-icon" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 4.5 3.3 8.3 8 9 4.7-.7 8-4.5 8-9V6z"/><path d="M12 8v5"/><circle cx="12" cy="16.5" r=".6" fill="currentColor"/></svg></span>
                <h1>Cek loker palsu</h1>
            </div>
            <p class="lead">Ragu dengan loker yang kamu temukan? Centang tanda yang sesuai, hasilnya langsung muncul.</p>
            <ul class="scam-facts">
                <li>10 pertanyaan</li>
                <li>Kurang dari 1 menit</li>
                <li>Tidak ada data yang dikirim</li>
            </ul>
        </div>
    </section>

    <section class="wrap scam-body">
        <div class="scam-list" id="checker">
            @foreach ($groups as $weight => [$gTitle, $gDesc])
                <div class="scam-group" data-w="{{ $weight }}">
                    <div class="scam-group-head"><h2>{{ $gTitle }}</h2><span>{{ $gDesc }}</span></div>
                    @foreach (array_filter($signs, fn ($s) => $s[0] === $weight) as [$w, $title, $desc])
                        <label class="sign">
                            <input type="checkbox" data-weight="{{ $w }}">
                            <span class="sign-box" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>
                            <span class="sign-text"><b>{{ $title }}</b><span>{{ $desc }}</span></span>
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>

        <aside class="verdict" id="verdict" data-level="ok" aria-live="polite">
            <div class="meter" id="meter" style="--p:0"><span id="score">–</span></div>
            <div class="verdict-text">
                <p class="verdict-label">Tingkat risiko</p>
                <b id="v-title">Belum ada tanda bahaya yang dicentang.</b>
                <p id="v-text">Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.</p>
                <button type="button" class="verdict-reset" id="reset" hidden>Ulangi</button>
            </div>
        </aside>
    </section>

    <section class="scam-help">
        <div class="wrap">
            <h2>Kalau sudah terlanjur</h2>
            <p class="lead">Jangan panik. Lakukan langkah ini secepatnya, berurutan.</p>
            <ol class="help-steps">
                @foreach ($steps as [$title, $desc])
                    <li><span class="help-num">{{ $loop->iteration }}</span><b>{{ $title }}</b><span>{{ $desc }}</span></li>
                @endforeach
            </ol>
            <div class="report-links">
                <span>Tempat melapor:</span>
                <a href="https://iasc.ojk.go.id" target="_blank" rel="noopener">iasc.ojk.go.id ↗</a>
                <a href="https://cekrekening.id" target="_blank" rel="noopener">cekrekening.id ↗</a>
                <a href="https://patrolisiber.id" target="_blank" rel="noopener">patrolisiber.id ↗</a>
            </div>
        </div>
    </section>

    @if ($posts->isNotEmpty())
        <section class="wrap" style="padding-top:clamp(40px,6vw,64px)">
            <h2 style="margin:0 0 18px">Bacaan terkait</h2>
            <div class="post-grid">@each('partials.post-card', $posts, 'post')</div>
        </section>
    @endif

    <section class="wrap" style="padding:32px 16px clamp(56px,8vw,88px)">
        <a href="{{ route('vacancies.index') }}" class="scam-cta">
            <span><b>Cari loker yang lebih aman</b>Lihat data loker remote yang sudah kami rangkum dari berbagai sumber.</span>
            <span aria-hidden="true">→</span>
        </a>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var boxes = document.querySelectorAll('#checker input');
    var verdict = document.getElementById('verdict');
    var meter = document.getElementById('meter');
    var reset = document.getElementById('reset');
    var max = 0;
    boxes.forEach(function (b) { max += +b.dataset.weight; });
    var levels = {
        ok: ['Belum ada tanda bahaya yang dicentang.', 'Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.'],
        low: ['Ada sedikit tanda yang perlu dicek.', 'Belum tentu penipuan. Cari nama perusahaannya di Google dan LinkedIn, dan pastikan emailnya dari domain resmi.'],
        warn: ['Hati-hati, risikonya cukup tinggi.', 'Jangan kirim data pribadi atau uang. Minta kontrak tertulis dan cek perusahaannya lebih dulu.'],
        bad: ['Sangat mungkin penipuan. Hentikan sekarang.', 'Perusahaan asli tidak meminta uang, top-up, atau OTP. Ikuti langkah di bawah.']
    };
    function update() {
        var score = 0, critical = false, any = false;
        boxes.forEach(function (b) {
            if (b.checked) { any = true; score += +b.dataset.weight; if (+b.dataset.weight === 3) critical = true; }
        });
        var level = critical || score >= 5 ? 'bad' : score >= 3 ? 'warn' : score > 0 ? 'low' : 'ok';
        var pct = Math.min(100, Math.round(score / max * 100 * (critical ? 2.2 : 1.6)));
        verdict.dataset.level = level;
        meter.style.setProperty('--p', pct);
        document.getElementById('score').textContent = {ok: '–', low: 'Rendah', warn: 'Sedang', bad: 'Tinggi'}[level];
        document.getElementById('v-title').textContent = levels[level][0];
        document.getElementById('v-text').textContent = levels[level][1];
        reset.hidden = !any;
    }
    boxes.forEach(function (b) { b.addEventListener('change', update); });
    reset.addEventListener('click', function () { boxes.forEach(function (b) { b.checked = false; }); update(); });
})();
</script>
@endpush
