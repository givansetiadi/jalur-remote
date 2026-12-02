<div class="price">
    <b>{{ $product->price_label }}</b>
    @if ($product->compare_price_label)
        <s>{{ $product->compare_price_label }}</s>
        <span class="save">Hemat {{ round((1 - $product->price / $product->compare_price) * 100) }}%</span>
    @endif
</div>
