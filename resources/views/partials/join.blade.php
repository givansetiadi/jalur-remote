<div class="join" id="gabung">
    <div>
        <h2>Email mingguan</h2>
        <p>Loker remote yang sudah dicek minggu itu, plus satu tips melamar. Satu email per minggu. Berhenti langganan kapan saja.</p>
    </div>
    @if (session('subscribed'))
        <p class="join-ok">Terima kasih, email kamu sudah tercatat.</p>
    @else
        <form method="post" action="{{ route('subscribe') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama" value="{{ old('name') }}" maxlength="80" aria-label="Nama">
            <select name="interest" aria-label="Posisimu sekarang">
                <option value="">Posisi sekarang (opsional)</option>
                @foreach (\App\Support\Options::INTERESTS as $key => $label)
                    <option value="{{ $key }}" @selected(old('interest') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required aria-label="Email">
            @error('email')<div class="error">{{ $message }}</div>@enderror
            <button class="btn">Daftar</button>
        </form>
    @endif
</div>
