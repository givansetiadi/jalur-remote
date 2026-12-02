{{-- Sampul produk: foto bila ada, selain itu sampul tipografis bergaya buku premium. --}}
@if ($product->image_url)
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
@else
    <div class="product-art">
        <small>{{ $site['site_name'] }} · Edisi Remote</small>
        <strong>{{ $product->name }}</strong>
        @icon($product->price > 0 ? 'sparkle' : 'download')
    </div>
@endif
