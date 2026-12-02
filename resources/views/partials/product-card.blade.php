<div class="card product">
    <a href="{{ route('products.show', $product) }}" class="product-cover" aria-label="{{ $product->name }}">
        @if ($product->badge)<span class="product-badge">{{ $product->badge }}</span>@endif
        @include('partials.product-art')
    </a>
    <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
    @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
    @if ($product->features)
        <ul class="checks">
            @foreach (array_slice($product->features, 0, 4) as $feature)<li>{{ $feature }}</li>@endforeach
        </ul>
    @endif
    @include('partials.price')
    <a href="{{ route('products.buy', $product) }}" class="btn {{ $product->is_featured ? 'btn--gold' : 'btn--dark' }} btn--block" target="_blank" rel="noopener">
        {{ $product->price > 0 ? 'Dapatkan sekarang' : 'Ambil gratis' }} @icon('arrow-up-right')
    </a>
</div>
