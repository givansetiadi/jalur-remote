<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', ['products' => Product::orderBy('sort_order')->orderByDesc('id')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Produk disimpan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Produk dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_price' => ['nullable', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:30'],
            'data_date' => ['nullable', 'date'],
            'lynk_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'roadmap_step' => ['nullable', 'integer', 'between:1,20'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        // Satu fitur per baris.
        $data['features'] = collect(preg_split('/\r?\n/', (string) ($data['features_text'] ?? '')))
            ->map(fn ($l) => trim(ltrim(trim($l), '-•*')))->filter()->values()->all();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->boolean('remove_photo') && $product?->image) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = null;
        }
        if ($request->hasFile('photo')) {
            if ($product?->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('photo')->store('products', 'public');
        }

        // Hanya satu produk unggulan.
        if ($data['is_featured']) {
            Product::where('is_featured', true)->when($product, fn ($q) => $q->whereKeyNot($product->id))->update(['is_featured' => false]);
        }

        unset($data['features_text'], $data['photo'], $data['remove_photo']);

        return $data;
    }
}
