<div class="card product">
    <a href="{{ route('products.show', $product) }}" class="product-media" aria-label="{{ $product->name }}">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="" loading="lazy">
        @else
            <span class="product-media-fallback" aria-hidden="true">🎒</span>
        @endif
    </a>
    @if ($product->badge)<span class="product-badge">{{ $product->badge }}</span>@endif
    <h3><a href="{{ route('products.show', $product) }}" style="color:inherit;text-decoration:none">{{ $product->name }}</a></h3>
    @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
    @if ($product->features)
        <ul class="checks">
            @foreach (array_slice($product->features, 0, 4) as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>
    @endif
    <div class="price">
        <b>{{ $product->price_label }}</b>
        @if ($product->compare_price_label)<s>{{ $product->compare_price_label }}</s>@endif
    </div>
    <a href="{{ route('products.buy', $product) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">Ambil di lynk.id ↗</a>
</div>
