<div class="join" id="gabung">
    <div>
        <span class="eyebrow">Surat mingguan</span>
        <h2>Kamu tidak harus <em>mencarinya sendirian.</em></h2>
        <p>Setiap minggu kami kirim loker remote pilihan yang sudah diverifikasi, satu langkah praktis untuk lamaranmu, dan kabar saat ada bahan baru. Singkat, tanpa spam, bisa berhenti kapan saja.</p>
    </div>
    @if (session('subscribed'))
        <div class="join-ok">
            <b>Selamat bergabung.</b>
            <span>Email kamu sudah tercatat. Sambil menunggu surat berikutnya, mulai dari jalur belajar yang paling cocok.</span>
            <a href="{{ route('paths.index') }}" class="link-arrow" style="justify-self:start;margin-top:8px">Pilih jalur belajar @icon('arrow-right')</a>
        </div>
    @else
        <form method="post" action="{{ route('subscribe') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama panggilan" value="{{ old('name') }}" maxlength="80" aria-label="Nama panggilan">
            <input type="email" name="email" placeholder="Alamat email" value="{{ old('email') }}" required aria-label="Alamat email">
            <select name="interest" aria-label="Posisimu sekarang">
                <option value="">Posisimu sekarang</option>
                @foreach (\App\Support\Options::INTERESTS as $key => $label)
                    <option value="{{ $key }}" @selected(old('interest') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('email')<div class="error">{{ $message }}</div>@enderror
            <button class="btn btn--gold">Gabung gratis @icon('arrow-right')</button>
            <small>@icon('lock') Email kamu tidak akan dibagikan ke siapa pun.</small>
        </form>
    @endif
</div>
