<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GenderTarget;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    /**
     * List all products, variants, and available studio images for admin management.
     */
    public function index(): View
    {
        $products = Product::query()
            ->with(['brand', 'category', 'images', 'variants'])
            ->latest()
            ->get();

        $imageDir = public_path('images/products');
        $availableImages = File::isDirectory($imageDir)
            ? collect(File::files($imageDir))
                ->map(fn (\SplFileInfo $file): string => '/images/products/' . $file->getFilename())
                ->sort()
                ->values()
            : collect();

        return view('admin.products.index', [
            'products' => $products,
            'brands' => Brand::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'availableImages' => $availableImages,
        ]);
    }

    /**
     * Store a new product with its primary studio image and initial variant.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'gender_target' => ['required', Rule::enum(GenderTarget::class)],
            'base_price' => ['required', 'numeric', 'min:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:product_variants,sku'],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:50'],
            'material_or_spec' => ['nullable', 'string', 'max:100'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'weight_gram' => ['required', 'integer', 'min:50'],
        ]);

        DB::transaction(function () use ($validated): void {
            $baseSlug = Str::slug($validated['name']);
            $slug = Product::query()->where('slug', $baseSlug)->exists()
                ? $baseSlug . '-' . strtolower(Str::random(4))
                : $baseSlug;

            $product = Product::query()->create([
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'gender_target' => GenderTarget::from($validated['gender_target']),
                'base_price' => $validated['base_price'],
                'is_active' => true,
            ]);

            $imageUrl = trim((string) ($validated['image_url'] ?? ''));
            if ($imageUrl === '') {
                $imageUrl = '/images/products/nike-pegasus-velocity-41.jpg';
            }

            ProductImage::query()->create([
                'product_id' => $product->id,
                'image_url' => $imageUrl,
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            ProductVariant::query()->create([
                'product_id' => $product->id,
                'sku' => strtoupper($validated['sku']),
                'size' => $validated['size'],
                'color' => $validated['color'],
                'material_or_spec' => $validated['material_or_spec'] ?? null,
                'price_override' => null,
                'stock_quantity' => $validated['stock_quantity'],
                'weight_gram' => $validated['weight_gram'],
            ]);
        });

        return back()->with('status', 'Produk baru dan varian awal berhasil ditambahkan.');
    }

    /**
     * Store an additional variant for an existing product.
     */
    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:100', 'unique:product_variants,sku'],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:50'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'material_or_spec' => ['nullable', 'string', 'max:100'],
            'price_override' => ['nullable', 'numeric', 'min:1000'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:9999'],
            'weight_gram' => ['required', 'integer', 'min:50'],
        ]);

        $imageUrl = trim((string) ($validated['image_url'] ?? ''));

        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => strtoupper(trim($validated['sku'])),
            'size' => trim($validated['size']),
            'color' => trim($validated['color']),
            'image_url' => $imageUrl !== '' ? $imageUrl : null,
            'material_or_spec' => ! empty($validated['material_or_spec']) ? trim($validated['material_or_spec']) : null,
            'price_override' => isset($validated['price_override']) && $validated['price_override'] !== ''
                ? $validated['price_override']
                : null,
            'stock_quantity' => (int) $validated['stock_quantity'],
            'weight_gram' => (int) $validated['weight_gram'],
        ]);

        return back()->with('status', "Varian baru untuk {$product->name} berhasil ditambahkan.");
    }

    /**
     * Toggle active visibility of a product in the storefront.
     */
    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('status', "Status aktif produk {$product->name} diperbarui.");
    }

    /**
     * Update variant stock quantity and optional price override.
     */
    public function updateVariantStock(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:9999'],
            'price_override' => ['nullable', 'numeric', 'min:1000'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);

        $payload = [
            'stock_quantity' => (int) $validated['stock_quantity'],
            'price_override' => isset($validated['price_override']) && $validated['price_override'] !== ''
                ? $validated['price_override']
                : null,
        ];

        if (array_key_exists('image_url', $validated)) {
            $img = trim((string) ($validated['image_url'] ?? ''));
            $payload['image_url'] = $img !== '' ? $img : null;
        }

        $variant->update($payload);

        return back()->with('status', "Stok & harga SKU {$variant->sku} diperbarui.");
    }
}
