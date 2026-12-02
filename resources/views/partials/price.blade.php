<div class="price">
    <b>{{ $product->price_label }}</b>
    @if ($product->compare_price_label)<s>{{ $product->compare_price_label }}</s>@endif
</div>
