@extends('layouts.site')

@section('title', 'Cek Loker Palsu')
@section('description', 'Jawab 10 pertanyaan singkat untuk mengecek apakah loker kerja dari rumah (WFH) yang kamu temukan berisiko penipuan.')

@php
$signs = [
    [3, 'Diminta bayar sesuatu', 'Biaya pendaftaran, pelatihan, seragam, deposit, atau "aktivasi akun".'],
    [3, 'Tugasnya like, subscribe, rating, atau "isi saldo"', 'Modus tugas berbayar: awalnya dibayar kecil, lalu diminta top-up.'],
    [3, 'Diminta data sensitif di awal', 'PIN, OTP, foto KTP sambil selfie, atau login rekening sebelum ada kontrak.'],
    [2, 'Gaji tidak masuk akal', 'Contoh: Rp500 ribu per hari untuk kerja 1 jam tanpa skill.'],
    [2, 'Dihubungi duluan lewat WhatsApp/Telegram oleh nomor asing', 'Padahal kamu tidak pernah melamar ke perusahaan itu.'],
    [2, 'Tidak ada interview sama sekali', 'Langsung "diterima" tanpa ditanya apa pun soal skill atau pengalaman.'],
    [1, 'Nama perusahaan tidak bisa dicek', 'Tidak ada situs resmi, LinkedIn, atau alamat yang jelas.'],
    [1, 'Email rekruter pakai Gmail/Yahoo', 'Perusahaan resmi biasanya memakai domain perusahaan (nama@perusahaan.com).'],
    [1, 'Kamu didesak untuk cepat memutuskan', '"Slot tinggal 2 orang, putuskan dalam 1 jam!"'],
    [1, 'Deskripsi kerjanya kabur', 'Hanya "kerja santai dari HP", tanpa penjelasan tugas yang jelas.'],
];
@endphp

@section('content')
    <section class="page-head">
        <div class="wrap" style="max-width:780px">
            <span class="eyebrow">🛡️ Alat gratis</span>
            <h1>Loker WFH ini asli atau penipuan?</h1>
            <p>Centang semua yang sesuai dengan loker yang kamu temukan. Hasilnya muncul langsung. Tidak ada data yang dikirim ke mana pun.</p>
        </div>
    </section>

    <section class="wrap" style="max-width:780px;padding-bottom:72px">
        <div class="checker" id="checker">
            @foreach ($signs as $i => [$weight, $title, $desc])
                <label>
                    <input type="checkbox" data-weight="{{ $weight }}">
                    <div><b>{{ $title }}</b><span>{{ $desc }}</span></div>
                </label>
            @endforeach
        </div>

        <div class="verdict" id="verdict" data-level="ok" aria-live="polite">
            <b>Belum ada tanda bahaya yang dicentang.</b>
            <span>Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.</span>
        </div>

        <div class="card prose" style="margin-top:32px">
            <h2 style="margin-top:0">Kalau sudah terlanjur?</h2>
            <ol>
                <li><strong>Hentikan komunikasi</strong> dan jangan transfer uang lagi, sekecil apa pun.</li>
                <li><strong>Simpan bukti</strong>: tangkapan layar chat, nomor rekening, dan bukti transfer.</li>
                <li><strong>Hubungi bank</strong> kamu untuk meminta pemblokiran rekening tujuan.</li>
                <li><strong>Laporkan</strong> nomor rekening atau telepon pelaku ke <a href="https://cekrekening.id" target="_blank" rel="noopener">cekrekening.id</a> dan ke <a href="https://patrolisiber.id" target="_blank" rel="noopener">patrolisiber.id</a>.</li>
                <li><strong>Ganti password</strong> dan aktifkan verifikasi dua langkah jika kamu sempat memberikan data login.</li>
            </ol>
        </div>

        @if ($posts->isNotEmpty())
            <h2 style="margin-top:48px;font-size:1.4rem">Bacaan soal keamanan</h2>
            <div class="grid grid-3">@each('partials.post-card', $posts, 'post')</div>
        @endif

        <div class="card" style="margin-top:32px;display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap">
            <div>
                <h3 style="margin-bottom:4px">Mau aman? Ambil loker dari daftar yang sudah dicek.</h3>
                <p class="muted" style="margin:0">Setiap loker kami cocokkan dengan situs resmi perusahaan.</p>
            </div>
            <a href="{{ route('vacancies.index') }}" class="btn btn--primary">Lihat loker remote</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var boxes = document.querySelectorAll('#checker input');
    var verdict = document.getElementById('verdict');
    var levels = {
        ok: ['Belum ada tanda bahaya yang dicentang.', 'Tetap cocokkan link lamaran dengan situs resmi perusahaan sebelum mengirim data.'],
        low: ['Ada sedikit tanda yang perlu dicek.', 'Belum tentu penipuan. Cari nama perusahaannya di Google dan LinkedIn, dan pastikan emailnya dari domain resmi.'],
        warn: ['Hati-hati, risikonya cukup tinggi.', 'Jangan kirim data pribadi atau uang. Minta kontrak tertulis dan cek perusahaannya lebih dulu.'],
        bad: ['Sangat mungkin penipuan. Hentikan sekarang.', 'Perusahaan asli tidak meminta uang, top-up, atau OTP. Jangan lanjutkan dan lihat langkah di bawah.']
    };
    function update() {
        var score = 0, critical = false;
        boxes.forEach(function (b) {
            if (b.checked) { score += +b.dataset.weight; if (+b.dataset.weight === 3) critical = true; }
        });
        var level = critical || score >= 5 ? 'bad' : score >= 3 ? 'warn' : score > 0 ? 'low' : 'ok';
        verdict.dataset.level = level === 'low' ? 'ok' : level;
        verdict.innerHTML = '<b>' + levels[level][0] + '</b><span>' + levels[level][1] + '</span>';
    }
    boxes.forEach(function (b) { b.addEventListener('change', update); });
})();
</script>
@endpush
