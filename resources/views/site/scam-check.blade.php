@extends('layouts.site')

@section('title', 'Cek Loker Palsu')
@section('description', 'Sepuluh pertanyaan singkat untuk mengecek apakah loker kerja dari rumah (WFH) yang kamu temukan berisiko penipuan.')

@php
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
@endphp

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 06</p>
            <h1>Cek loker palsu</h1>
            <p class="lead">Centang yang sesuai dengan loker yang kamu temukan. Hasilnya langsung muncul di bawah. Tidak ada data yang dikirim ke mana pun.</p>
        </div>
    </section>

    <section class="wrap" style="max-width:820px;padding-top:28px;padding-bottom:clamp(56px,8vw,88px)">
        <div class="checker" id="checker">
            @foreach ($signs as [$weight, $title, $desc])
                <label>
                    <input type="checkbox" data-weight="{{ $weight }}">
                    <span><b>{{ $title }}</b><span>{{ $desc }}</span></span>
                    <em @class(['w3' => $weight === 3])>{{ [1 => 'waspada', 2 => 'bahaya', 3 => 'fatal'][$weight] }}</em>
                </label>
            @endforeach
        </div>

        <div class="verdict" id="verdict" data-level="ok" aria-live="polite">
            <span class="verdict-score" id="score">0%</span>
            <div><b id="v-title">Belum ada tanda bahaya yang dicentang.</b><p id="v-text">Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.</p></div>
        </div>

        <div class="prose" style="margin-top:40px">
            <h2>Kalau sudah terlanjur</h2>
            <ol>
                <li><strong>Hentikan komunikasi</strong> dan jangan transfer uang lagi, sekecil apa pun.</li>
                <li><strong>Simpan bukti</strong>: tangkapan layar chat, nomor rekening, dan bukti transfer.</li>
                <li><strong>Hubungi bank</strong> kamu untuk meminta pemblokiran rekening tujuan.</li>
                <li><strong>Laporkan</strong> nomor rekening atau telepon pelaku ke <a href="https://cekrekening.id" target="_blank" rel="noopener">cekrekening.id</a> dan <a href="https://patrolisiber.id" target="_blank" rel="noopener">patrolisiber.id</a>.</li>
                <li><strong>Ganti password</strong> dan aktifkan verifikasi dua langkah jika kamu sempat memberikan data login.</li>
            </ol>
        </div>

        @if ($posts->isNotEmpty())
            <h2 style="margin-top:40px">Bacaan terkait</h2>
            <div class="post-grid">@each('partials.post-card', $posts, 'post')</div>
        @endif

        <p style="margin-top:32px">Lebih aman memilih dari <a href="{{ route('vacancies.index') }}">loker yang sudah kami cek</a>.</p>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var boxes = document.querySelectorAll('#checker input');
    var verdict = document.getElementById('verdict');
    var max = 0;
    boxes.forEach(function (b) { max += +b.dataset.weight; });
    var levels = {
        ok: ['Belum ada tanda bahaya yang dicentang.', 'Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.'],
        low: ['Ada sedikit tanda yang perlu dicek.', 'Belum tentu penipuan. Cari nama perusahaannya di Google dan LinkedIn, dan pastikan emailnya dari domain resmi.'],
        warn: ['Hati-hati, risikonya cukup tinggi.', 'Jangan kirim data pribadi atau uang. Minta kontrak tertulis dan cek perusahaannya lebih dulu.'],
        bad: ['Sangat mungkin penipuan. Hentikan sekarang.', 'Perusahaan asli tidak meminta uang, top-up, atau OTP. Ikuti langkah di bawah.']
    };
    function update() {
        var score = 0, critical = false;
        boxes.forEach(function (b) {
            if (b.checked) { score += +b.dataset.weight; if (+b.dataset.weight === 3) critical = true; }
        });
        var level = critical || score >= 5 ? 'bad' : score >= 3 ? 'warn' : score > 0 ? 'low' : 'ok';
        var pct = Math.min(100, Math.round(score / max * 100 * (critical ? 2.2 : 1.6)));
        verdict.dataset.level = level === 'low' ? 'ok' : level;
        document.getElementById('score').textContent = pct + '%';
        document.getElementById('v-title').textContent = levels[level][0];
        document.getElementById('v-text').textContent = levels[level][1];
    }
    boxes.forEach(function (b) { b.addEventListener('change', update); });
})();
</script>
@endpush
