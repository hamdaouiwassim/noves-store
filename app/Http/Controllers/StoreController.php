<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->withCount('products')])
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $activeCategorySlug = $request->string('category', 'all')->toString();
        $activeSubSlug = $request->string('sub', 'all')->toString();
        $promoOnly = $request->boolean('promo');
        $search = $request->string('q', '')->trim()->toString();
        $sort = $request->string('sort', 'featured')->toString();

        $query = Product::with(['category', 'subcategory']);

        if ($promoOnly) {
            $query->whereNotNull('promo_price')->whereColumn('promo_price', '<', 'price');
        }

        $activeCategory = null;
        if ($activeCategorySlug !== 'all') {
            $activeCategory = $categories->firstWhere('slug', $activeCategorySlug);
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($activeSubSlug !== 'all' && $activeCategory) {
            $sub = $activeCategory->children->firstWhere('slug', $activeSubSlug);
            if ($sub) {
                $query->where('subcategory_id', $sub->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                  ->orWhere('name_fr', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('short_desc_ar', 'like', "%{$search}%")
                  ->orWhere('short_desc_fr', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'price-asc' => $query->orderBy('price', 'asc'),
            'price-desc' => $query->orderBy('price', 'desc'),
            'alpha' => $query->orderBy('name_ar', 'asc'),
            default => $query->orderByDesc('is_featured')->orderBy('id'),
        };

        $products = $query->get();
        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->orderBy('id')
            ->take(8)
            ->get();

        $isFiltered = $activeCategorySlug !== 'all' || $activeSubSlug !== 'all' || $promoOnly || $search !== '';
        $promoCount = Product::whereNotNull('promo_price')->whereColumn('promo_price', '<', 'price')->count();

        return view('store.index', compact(
            'categories',
            'products',
            'featuredProducts',
            'activeCategory',
            'activeCategorySlug',
            'activeSubSlug',
            'promoOnly',
            'promoCount',
            'search',
            'sort',
            'isFiltered'
        ));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'subcategory']);
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->withCount('products')->orderBy('sort_order')])
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $promoCount = Product::whereNotNull('promo_price')->whereColumn('promo_price', '<', 'price')->count();

        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $extras = Product::with('category')
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($extras);
        }

        return view('store.product', compact('product', 'related', 'categories', 'promoCount'));
    }

    public function downloadDocument(Product $product): BinaryFileResponse
    {
        if (!$product->document_path || !file_exists(public_path($product->document_path))) {
            abort(404);
        }

        $downloadName = Str::slug($product->sku ?: $product->slug) . '-datasheet.pdf';

        return response()->download(public_path($product->document_path), $downloadName);
    }
}
