@extends('layouts.site')

@section('title', 'Review CV')
@section('description', 'CV kamu aku cek langsung: dapat nilai dan masukan tertulis yang bisa langsung kamu perbaiki. Rp10.000 per review.')

@php
    $wa = 'https://wa.me/6281947464105?text='.rawurlencode("Halo Queenova Tech, saya mau review CV (Rp10.000).\nPosisi yang saya incar: ");
    $aspects = [
        ['Format & ATS', 'Rapi, mudah dibaca, dan aman dibaca sistem penyaring lamaran.'],
        ['Bagian atas & summary', 'Kontak, link, dan ringkasan diri yang langsung menjawab "kamu siapa".'],
        ['Pengalaman & pencapaian', 'Poin pengalaman yang menunjukkan hasil, bukan sekadar daftar tugas.'],
        ['Kecocokan dengan posisi', 'Apakah CV-mu nyambung dengan pekerjaan yang kamu incar.'],
        ['Bahasa', 'Ejaan, tata bahasa, dan pilihan kata, baik Indonesia maupun Inggris.'],
    ];
    $steps = [
        ['Chat WhatsApp', 'Klik tombol di bawah. Sebutkan posisi yang kamu incar.'],
        ['Kirim CV & bayar', 'Kirim CV dalam bentuk PDF. Info pembayaran Rp10.000 dikirim lewat chat.'],
        ['Dicek langsung', 'CV-mu aku baca dan nilai sendiri, bukan mesin.'],
        ['Terima hasilnya', 'Nilai per bagian dan masukan tertulis dikirim lewat WhatsApp.'],
    ];
@endphp

@section('content')
    <section class="cvr-head">
        <div class="wrap cvr-head-in">
            <div>
                <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 05</p>
                <h1>Review CV</h1>
                <p class="lead">Kirim CV-mu, aku cek langsung, lalu kamu dapat nilai dan masukan yang jelas: apa yang sudah bagus, apa yang perlu diperbaiki, dan cara memperbaikinya.</p>
                <a href="{{ $wa }}" class="btn cvr-wa" target="_blank" rel="noopener">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.3-.4.8-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
                    Chat WhatsApp untuk review
                </a>
            </div>
            <div class="cvr-price">
                <span>Biaya per review</span>
                <b>Rp10.000</b>
                <p>Satu CV, aku cek langsung sendiri.</p>
            </div>
        </div>
    </section>

    <section class="wrap cvr-body">
        <div>
            <h2>Yang akan dinilai</h2>
            <p class="muted">Setiap bagian diberi nilai, disertai masukan tertulis.</p>
            <ol class="cvr-aspects">
                @foreach ($aspects as [$title, $desc])
                    <li><span>{{ $loop->iteration }}</span><div><b>{{ $title }}</b><p>{{ $desc }}</p></div></li>
                @endforeach
            </ol>
        </div>
        <div>
            <h2>Yang kamu dapat</h2>
            <ul class="cvr-gets">
                <li>Nilai untuk setiap bagian CV</li>
                <li>Masukan tertulis: yang sudah bagus dan yang perlu diperbaiki</li>
                <li>Prioritas perbaikan, mana yang dikerjakan dulu</li>
                <li>Contoh kalimat perbaikan kalau dibutuhkan</li>
            </ul>
            <div class="cvr-note">
                <b>Dicek manual, bukan AI</b>
                Setiap CV aku baca satu per satu. Hasilnya aku kirim secepatnya sesuai antrean.
            </div>
        </div>
    </section>

    <section class="cvr-how">
        <div class="wrap">
            <h2>Cara pesan</h2>
            <ol class="cvr-steps">
                @foreach ($steps as [$title, $desc])
                    <li><span>{{ $loop->iteration }}</span><b>{{ $title }}</b><p>{{ $desc }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="wrap cvr-end">
        <div class="cvr-cta">
            <div>
                <h2>Siap CV-mu dicek?</h2>
                <p>Rp10.000 per review. Chat dulu, bayar setelah CV-mu aku terima.</p>
            </div>
            <a href="{{ $wa }}" class="btn cvr-wa" target="_blank" rel="noopener">Chat WhatsApp ↗</a>
        </div>
        <p class="cvr-fine">WhatsApp Queenova Tech: <a href="{{ $wa }}" target="_blank" rel="noopener">0819-4746-4105</a>. CV-mu hanya dipakai untuk keperluan review dan tidak dibagikan ke pihak lain.</p>
    </section>
@endsection
