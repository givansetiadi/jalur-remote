<div class="join" id="gabung">
    <div>
        <h2>Email mingguan</h2>
        <p>Loker remote yang sudah dicek minggu itu. Satu email per minggu, bisa berhenti kapan saja.</p>
    </div>
    @if (session('subscribed'))
        <p class="join-ok">Terima kasih, email kamu sudah tercatat.</p>
    @else
        <form method="post" action="{{ route('subscribe') }}" class="join-form">
            @csrf
            <input type="email" name="email" placeholder="Email kamu" value="{{ old('email') }}" required aria-label="Email">
            <button class="btn">Daftar</button>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </form>
    @endif
</div>
