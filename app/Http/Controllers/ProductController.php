<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('site.products.index', ['products' => Product::published()->get()]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_published, 404);

        return view('site.products.show', [
            'product' => $product,
            'others' => Product::published()->whereKeyNot($product->id)->take(3)->get(),
        ]);
    }

    /** Catat klik lalu teruskan ke halaman produk di lynk.id. */
    public function buy(Product $product)
    {
        abort_unless($product->is_published && $product->buy_url, 404);
        $product->increment('clicks');

        return redirect()->away($product->buy_url);
    }
}
