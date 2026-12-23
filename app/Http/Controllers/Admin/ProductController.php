<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'subcategory'])->latest('id')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $mainCategories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        return view('admin.products.form', [
            'product' => new Product(['unit_ar' => 'للوحدة', 'stock' => 25, 'image' => 'assets/products/kit-home.jpg']),
            'mainCategories' => $mainCategories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAndPrepare($request);
        Product::create($data);
        return redirect()->route('admin.products.index')->with('toast', 'تمت إضافة المنتج بنجاح');
    }

    public function edit(Product $product): View
    {
        $mainCategories = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'mainCategories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateAndPrepare($request, $product);
        $product->update($data);
        return redirect()->route('admin.products.index')->with('toast', 'تم تحديث المنتج بنجاح');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('toast', 'تم حذف المنتج');
    }

    private function validateAndPrepare(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:200'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'promo_price' => ['nullable', 'integer', 'min:1', 'lt:price'],
            'unit_ar' => ['required', 'string', 'max:60'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'badge_variant' => ['nullable', 'in:solar,eco,neutral'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'gallery_files' => ['nullable', 'array', 'max:10'],
            'gallery_files.*' => ['nullable', 'image', 'max:4096'],
            'remove_gallery' => ['nullable', 'array'],
            'document_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'short_desc_ar' => ['required', 'string'],
            'description_ar' => ['nullable', 'string'],
            'specs_text' => ['nullable', 'string'],
            'details_text' => ['nullable', 'string'],
        ]);

        $image = ($validated['image_path'] ?? null) ?: ($product?->image ?? 'assets/products/kit-home.jpg');
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/products'), $filename);
            $image = 'assets/products/' . $filename;
        }

        $removeGallery = $request->input('remove_gallery', []);
        $gallery = collect($product?->gallery_json ?? [])
            ->reject(fn ($path) => in_array($path, $removeGallery, true))
            ->values()
            ->all();

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $gFile) {
                if (!$gFile) continue;
                $gName = time() . '-' . $idx . '-' . Str::slug(pathinfo($gFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gFile->getClientOriginalExtension();
                $gFile->move(public_path('assets/products'), $gName);
                $gallery[] = 'assets/products/' . $gName;
            }
        }

        $documentPath = $request->boolean('remove_document') ? null : $product?->document_path;
        if ($request->hasFile('document_file')) {
            $doc = $request->file('document_file');
            $docDir = public_path('assets/documents');
            if (!is_dir($docDir)) {
                mkdir($docDir, 0755, true);
            }
            $docName = time() . '-' . Str::slug(pathinfo($doc->getClientOriginalName(), PATHINFO_FILENAME)) . '.pdf';
            $doc->move($docDir, $docName);
            $documentPath = 'assets/documents/' . $docName;
        }

        $specs = collect(preg_split('/[\r\n,،]+/u', $validated['specs_text'] ?? ''))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        $details = [];
        foreach (preg_split('/\r\n|\r|\n/', $validated['details_text'] ?? '') as $line) {
            if (str_contains($line, ':')) {
                [$k, $v] = array_map('trim', explode(':', $line, 2));
                if ($k !== '' && $v !== '') {
                    $details[$k] = $v;
                }
            }
        }

        $slug = ($validated['slug'] ?? null) ?: ($product?->slug ?: Str::slug($validated['sku']));
        if (!$product && Product::where('slug', $slug)->exists()) {
            $slug .= '-' . random_int(10, 99);
        }

        return [
            'name_ar' => $validated['name_ar'],
            'sku' => $validated['sku'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'subcategory_id' => ($validated['subcategory_id'] ?? null) ?: null,
            'price' => $validated['price'],
            'promo_price' => ($validated['promo_price'] ?? null) ?: null,
            'unit_ar' => $validated['unit_ar'],
            'stock' => $validated['stock'],
            'badge_text' => ($validated['badge_text'] ?? null) ?: null,
            'badge_variant' => ($validated['badge_text'] ?? null) ? ($validated['badge_variant'] ?? 'solar') : null,
            'image' => $image,
            'gallery_json' => array_values(array_unique($gallery)),
            'document_path' => $documentPath,
            'short_desc_ar' => $validated['short_desc_ar'],
            'description_ar' => $this->sanitizeRichText($validated['description_ar'] ?? null),
            'specs_json' => $specs,
            'details_json' => $details,
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function sanitizeRichText(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $clean = strip_tags($html, '<p><br><strong><b><em><i><u><h2><h3><ul><ol><li><a><blockquote>');
        return preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
    }
}
