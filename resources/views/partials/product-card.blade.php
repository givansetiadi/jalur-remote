<div class="product">
    @if ($product->image_url)
        <a href="{{ route('products.show', $product) }}" class="product-img"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"></a>
    @endif
    <div class="product-body">
        <div class="product-top">
            @include('partials.price')
            @if ($product->badge)<span class="badge">{{ $product->badge }}</span>@endif
        </div>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        @if ($product->data_date)<span class="data-date">Data digenerate {{ $product->data_date->translatedFormat('j F Y') }}</span>@endif
        @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
        @if ($product->features)
            <ul class="list">@foreach (array_slice($product->features, 0, 4) as $feature)<li>{{ $feature }}</li>@endforeach</ul>
        @endif
        <a href="{{ route('products.buy', $product) }}" class="btn btn--block" target="_blank" rel="noopener">{{ $product->price > 0 ? 'Beli di lynk.id' : 'Ambil gratis di lynk.id' }} ↗</a>
    </div>
</div>
