<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true);

        // 1. Filtro per categoria (slug)
        if ($request->filled('categoria')) {
            $slug = $request->query('categoria');
            $query->whereHas('category', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        // 2. Filtro per brand
        if ($request->filled('brand')) {
            $brand = $request->query('brand');
            $query->where('brand', $brand);
        }

        // 3. Ricerca su nome, brand, descrizione o SKU varianti
        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($vq) use ($search) {
                        $vq->where('sku', 'like', "%{$search}%");
                    });
            });
        }

        // 4. Filtro prezzo minimo / massimo (basato sulle varianti)
        if ($request->filled('prezzo_min')) {
            $min = (float) $request->query('prezzo_min');
            $query->whereHas('variants', function ($vq) use ($min) {
                $vq->where('price', '>=', $min);
            });
        }

        if ($request->filled('prezzo_max')) {
            $max = (float) $request->query('prezzo_max');
            $query->whereHas('variants', function ($vq) use ($max) {
                $vq->where('price', '<=', $max);
            });
        }

        // 5. Ordinamento
        $sort = $request->query('sort', 'newest');

        switch ($sort) {
            case 'price_asc':
                $query->withMin('variants', 'price')
                    ->orderBy('variants_min_price', 'asc');
                break;

            case 'price_desc':
                $query->withMax('variants', 'price')
                    ->orderBy('variants_max_price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Product::where('is_active', true)
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(Request $request, $slug)
    {
        $product = Product::with(['category', 'variants' => function ($q) {
            $q->orderBy('id');
        }])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $variants = $product->variants;
        $requestedVariantId = (int) $request->query('variant');

        $selectedVariant = $variants->firstWhere('id', $requestedVariantId)
            ?? $variants->first(fn ($v) => $v->stock_quantity > 0)
            ?? $variants->first();

        $relatedProducts = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
            })
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'selectedVariant', 'relatedProducts'));
    }
}