<?php

namespace Tests\Feature;

use App\Enums\GenderTarget;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_sports_store_layout_with_navbar_footer_and_erd_products(): void
    {
        $brand = Brand::query()->create(['name' => 'Nike']);
        $category = Category::query()->create(['name' => 'Lari', 'slug' => 'lari']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Nike Pegasus Velocity 41',
            'slug' => 'nike-pegasus-velocity-41',
            'description' => 'Sepatu lari responsif.',
            'gender_target' => GenderTarget::Unisex,
            'base_price' => 1799000,
            'is_active' => true,
        ]);
        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'NK-PEG-42-BLK',
            'size' => '42',
            'color' => 'Hitam',
            'image_url' => '/images/products/adidas-club-skort-black.jpg',
            'material_or_spec' => 'Engineered Mesh',
            'stock_quantity' => 10,
            'weight_gram' => 600,
        ]);
        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'NK-PEG-42-PNK',
            'size' => '42',
            'color' => 'Pink',
            'image_url' => '/images/products/adidas-club-skort-pink.jpg',
            'material_or_spec' => 'Engineered Mesh',
            'stock_quantity' => 8,
            'weight_gram' => 600,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Podium Sport');
        $response->assertSee('podium-sport-logo.png');
        $response->assertSee('podium-sport-mark.png');
        $response->assertSee('data-card-variant-btn', false);
        $response->assertSee('data-card-color-swatch', false);
        $response->assertSee('data-card-image', false);
        $response->assertSee('data-variant-image="/images/products/adidas-club-skort-pink.jpg"', false);
        $response->assertSee('data-quick-view-btn', false);
        $response->assertSee('data-hero-slide="0"', false);
        $response->assertSee('nike-hero-model.jpg', false);
        $response->assertSee('id="bestseller-track"', false);
        $response->assertSee('Belanja Berdasarkan Kategori');
        $response->assertSee('Produk Terlaris');
        $response->assertSee('id="sort-filter"', false);
        $response->assertSee('id="in-stock-filter"', false);
        $response->assertSee('id="quick-view-modal"', false);
        $response->assertSee('Instagram Podium Sport');
        $response->assertSee('TikTok Podium Sport');
        $response->assertSee('WhatsApp Podium Sport');
        $response->assertSee('Twitter Podium Sport');

        $detail = $this->get(route('products.show', $product));
        $detail->assertStatus(200);
        $detail->assertSee('id="detail-main-image"', false);
        $detail->assertSee('data-gallery-thumb="/images/products/adidas-club-skort-pink.jpg"', false);
        $detail->assertSee('id="selected-variant-price"', false);
        $detail->assertSee('id="selected-variant-summary"', false);
        $detail->assertSee('data-variant-option', false);
        $detail->assertSee('data-variant-price="1799000"', false);
        $detail->assertSee('id="qty-decrease"', false);
        $detail->assertSee('id="qty-increase"', false);
        $response->assertSee('Navigasi utama');
        $response->assertSee('Nike Pegasus Velocity 41');
        $response->assertSee('Keranjang Belanja');
        $response->assertSee('Seluruh hak cipta dilindungi');
        $response->assertSee(route('locale.switch', 'en'), false);
    }

    public function test_storefront_supports_switching_locale_between_id_and_en(): void
    {
        $brand = Brand::query()->create(['name' => 'Nike']);
        $category = Category::query()->create(['name' => 'Lari', 'slug' => 'lari']);
        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Nike Pegasus 41',
            'slug' => 'nike-pegasus-41',
            'description' => 'Sepatu lari.',
            'gender_target' => GenderTarget::Unisex,
            'base_price' => 1799000,
            'is_active' => true,
        ]);

        $this->get('/lang/en')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'en')
            ->assertCookie('podium_locale', 'en');

        $english = $this->get('/');
        $english->assertStatus(200);
        $english->assertSee('Shop New Arrivals');
        $english->assertSee('Shop by Category');
        $english->assertSee('All rights reserved.');
        $english->assertSee('Newsletter &amp; Guarantee', false);

        $this->get('/lang/id')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'id');

        $indonesian = $this->get('/');
        $indonesian->assertStatus(200);
        $indonesian->assertSee('Belanja Produk Baru');
        $indonesian->assertSee('Seluruh hak cipta dilindungi.');
    }

    public function test_authenticated_user_can_rate_product_and_switch_color_variants_with_matching_images(): void
    {
        $user = User::factory()->create();
        $brand = Brand::query()->create(['name' => 'Specs']);
        $category = Category::query()->create(['name' => 'Sepak Bola', 'slug' => 'sepak-bola']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Specs Lightspeed Reborn FG',
            'slug' => 'specs-lightspeed-reborn-fg',
            'description' => 'Sepatu bola ringan.',
            'gender_target' => GenderTarget::Men,
            'base_price' => 629000,
            'is_active' => true,
        ]);

        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'SP-RED-41',
            'size' => '41',
            'color' => 'Merah Hitam',
            'image_url' => '/images/products/specs-lightspeed-reborn-fg.jpg',
            'stock_quantity' => 8,
            'weight_gram' => 560,
        ]);

        ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'SP-BLU-42',
            'size' => '42',
            'color' => 'Biru Elektrik',
            'image_url' => '/images/products/specs-lightspeed-reborn-blue.jpg',
            'stock_quantity' => 5,
            'weight_gram' => 580,
        ]);

        $this->actingAs($user)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Warna biru elektrik sesuai foto dan traksi mantap!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => 5,
        ]);
        $this->assertSame(1, Review::query()->where('product_id', $product->id)->count());

        $detail = $this->actingAs($user)->get(route('products.show', $product));
        $detail->assertStatus(200);
        $detail->assertSee('data-detail-color-swatch', false);
        $detail->assertSee('specs-lightspeed-reborn-blue.jpg', false);
        $detail->assertSee('5.0');
        $detail->assertSee('Warna biru elektrik sesuai foto dan traksi mantap!');
    }
}
