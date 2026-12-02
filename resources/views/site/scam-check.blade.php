@extends('layouts.site')

@section('title', 'Cek Loker Palsu')
@section('description', 'Jawab 10 pertanyaan singkat untuk mengecek apakah loker kerja dari rumah (WFH) yang kamu temukan berisiko penipuan.')

@php
$signs = [
    [3, 'Diminta membayar sesuatu', 'Biaya pendaftaran, pelatihan, seragam, deposit, atau "aktivasi akun".'],
    [3, 'Tugasnya like, subscribe, rating, atau "isi saldo"', 'Modus tugas berbayar: awalnya dibayar kecil, lalu diminta top-up.'],
    [3, 'Diminta data sensitif di awal', 'PIN, OTP, foto KTP sambil selfie, atau login rekening sebelum ada kontrak.'],
    [2, 'Gaji tidak masuk akal', 'Contoh: Rp500 ribu per hari untuk kerja satu jam tanpa keahlian.'],
    [2, 'Dihubungi duluan oleh nomor asing', 'Lewat WhatsApp atau Telegram, padahal kamu tidak pernah melamar.'],
    [2, 'Tidak ada interview sama sekali', 'Langsung "diterima" tanpa ditanya soal kemampuan atau pengalaman.'],
    [1, 'Perusahaan tidak bisa dilacak', 'Tidak ada situs resmi, LinkedIn, atau alamat yang jelas.'],
    [1, 'Rekruter memakai email gratisan', 'Perusahaan resmi biasanya memakai domain sendiri (nama@perusahaan.com).'],
    [1, 'Kamu didesak cepat memutuskan', '"Slot tinggal dua orang, putuskan dalam satu jam!"'],
    [1, 'Deskripsi pekerjaannya kabur', 'Hanya "kerja santai dari HP", tanpa penjelasan tugas yang jelas.'],
];
@endphp

@section('content')
    <section class="page-hero">
        <div class="wrap" style="max-width:860px">
            <span class="eyebrow">Alat gratis</span>
            <h1>Loker ini asli, <em>atau jebakan?</em></h1>
            <p class="lead">Centang semua yang sesuai dengan loker yang kamu temukan. Hasilnya muncul langsung, dan tidak ada data yang dikirim ke mana pun.</p>
        </div>
    </section>

    <section class="wrap" style="max-width:860px;padding-top:clamp(40px,6vw,64px);padding-bottom:clamp(72px,9vw,112px)">
        <div class="checker" id="checker">
            @foreach ($signs as [$weight, $title, $desc])
                <label>
                    <input type="checkbox" data-weight="{{ $weight }}">
                    <div><b>{{ $title }}</b><span>{{ $desc }}</span></div>
                    <em @class(['w3' => $weight === 3])>{{ [1 => 'Waspada', 2 => 'Bahaya', 3 => 'Fatal'][$weight] }}</em>
                </label>
            @endforeach
        </div>

        <div class="verdict" id="verdict" data-level="ok" aria-live="polite">
            <div class="verdict-meter" id="meter" style="--p:0"><span id="score">0</span></div>
            <div><b id="v-title">Belum ada tanda bahaya yang dicentang.</b><p id="v-text">Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.</p></div>
        </div>

        <div class="card prose" style="margin-top:40px;padding:clamp(24px,4vw,40px)">
            <span class="kicker">Langkah darurat</span>
            <h2 style="margin-top:8px">Kalau sudah <em>terlanjur?</em></h2>
            <ol>
                <li><strong>Hentikan komunikasi</strong> dan jangan transfer uang lagi, sekecil apa pun.</li>
                <li><strong>Simpan bukti</strong>: tangkapan layar chat, nomor rekening, dan bukti transfer.</li>
                <li><strong>Hubungi bank</strong> kamu untuk meminta pemblokiran rekening tujuan.</li>
                <li><strong>Laporkan</strong> nomor rekening atau telepon pelaku ke <a href="https://cekrekening.id" target="_blank" rel="noopener">cekrekening.id</a> dan <a href="https://patrolisiber.id" target="_blank" rel="noopener">patrolisiber.id</a>.</li>
                <li><strong>Ganti password</strong> dan aktifkan verifikasi dua langkah jika kamu sempat memberikan data login.</li>
            </ol>
        </div>

        @if ($posts->isNotEmpty())
            <div class="head" style="margin-top:64px"><div><span class="eyebrow">Bacaan keamanan</span><h2>Kenali <em>polanya.</em></h2></div></div>
            <div class="grid grid-2">@each('partials.post-card', $posts, 'post')</div>
        @endif

        <div class="seal" style="margin-top:48px;justify-content:space-between;flex-wrap:wrap">
            <div style="display:flex;gap:18px;align-items:center">
                <div class="seal-badge">@icon('shield')</div>
                <div><b>Ingin lebih tenang?</b><span>Pilih dari loker yang sudah kami verifikasi ke sumber resmi.</span></div>
            </div>
            <a href="{{ route('vacancies.index') }}" class="btn btn--dark">Lihat loker terverifikasi @icon('arrow-right')</a>
        </div>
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
        bad: ['Sangat mungkin penipuan. Hentikan sekarang.', 'Perusahaan asli tidak meminta uang, top-up, atau OTP. Jangan lanjutkan dan ikuti langkah darurat di bawah.']
    };
    function update() {
        var score = 0, critical = false;
        boxes.forEach(function (b) {
            if (b.checked) { score += +b.dataset.weight; if (+b.dataset.weight === 3) critical = true; }
        });
        var level = critical || score >= 5 ? 'bad' : score >= 3 ? 'warn' : score > 0 ? 'low' : 'ok';
        var pct = Math.min(100, Math.round(score / max * 100 * (critical ? 2.2 : 1.6)));
        verdict.dataset.level = level === 'low' ? 'ok' : level;
        document.getElementById('meter').style.setProperty('--p', pct);
        document.getElementById('score').textContent = pct + '%';
        document.getElementById('v-title').textContent = levels[level][0];
        document.getElementById('v-text').textContent = levels[level][1];
    }
    boxes.forEach(function (b) { b.addEventListener('change', update); });
})();
</script>
@endpush
