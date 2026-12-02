<div class="join" id="gabung">
    <div>
        <span class="eyebrow" style="color:var(--sun)">Ditemani, bukan ditinggal</span>
        <h2>Dapat loker remote & tips tiap minggu di email.</h2>
        <p>Satu email per minggu: loker pilihan yang sudah dicek, satu tips praktis, dan kabar kalau ada template baru. Tanpa spam, bisa berhenti kapan saja.</p>
    </div>
    @if (session('subscribed'))
        <div class="join-ok">🎉 Kamu sudah terdaftar. Sampai ketemu di email minggu ini!</div>
    @else
        <form method="post" action="{{ route('subscribe') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama panggilan (opsional)" value="{{ old('name') }}" maxlength="80" aria-label="Nama panggilan">
            <input type="email" name="email" placeholder="Email kamu" value="{{ old('email') }}" required aria-label="Email">
            <select name="interest" aria-label="Posisimu sekarang">
                <option value="">Posisimu sekarang…</option>
                @foreach (\App\Support\Options::INTERESTS as $key => $label)
                    <option value="{{ $key }}" @selected(old('interest') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('email')<div class="error">{{ $message }}</div>@enderror
            <button class="btn btn--sun">Gabung gratis</button>
        </form>
    @endif
</div>
