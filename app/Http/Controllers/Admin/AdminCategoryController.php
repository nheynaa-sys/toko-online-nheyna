<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    /**
     * Display categories and official brands management view.
     */
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->with('parent')->withCount('products')->orderBy('id')->get(),
            'brands' => Brand::query()->withCount('products')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new product category or subcategory.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Category::query()->where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(3));
        }

        Category::query()->create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'parent_id' => ! empty($validated['parent_id']) ? (int) $validated['parent_id'] : null,
        ]);

        return back()->with('status', "Kategori '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Store a new official brand.
     */
    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'],
            'logo_url' => ['nullable', 'string', 'max:255'],
        ]);

        $name = trim($validated['name']);
        $logoUrl = trim((string) ($validated['logo_url'] ?? ''));

        Brand::query()->create([
            'name' => $name,
            'logo_url' => $logoUrl !== '' ? $logoUrl : null,
        ]);

        return back()->with('status', "Brand '{$name}' berhasil ditambahkan.");
    }

    /**
     * Update an existing brand name or optional logo path.
     */
    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('brands', 'name')->ignore($brand->id)],
            'logo_url' => ['nullable', 'string', 'max:255'],
        ]);

        $name = trim($validated['name']);
        $logoUrl = trim((string) ($validated['logo_url'] ?? ''));

        $brand->update([
            'name' => $name,
            'logo_url' => $logoUrl !== '' ? $logoUrl : null,
        ]);

        return back()->with('status', "Brand '{$name}' berhasil diperbarui.");
    }

    /**
     * Delete a brand when no catalog products depend on it.
     */
    public function destroyBrand(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->withErrors([
                'brand' => "Brand '{$brand->name}' masih digunakan oleh produk di katalog dan tidak dapat dihapus.",
            ]);
        }

        $name = $brand->name;
        $brand->delete();

        return back()->with('status', "Brand '{$name}' berhasil dihapus.");
    }
}
