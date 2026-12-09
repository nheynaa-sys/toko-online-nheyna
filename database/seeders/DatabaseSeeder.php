<?php

namespace Database\Seeders;

use App\Enums\DiscountType;
use App\Enums\GenderTarget;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Voucher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@podiumsport.id'],
            [
                'full_name' => 'Raka Pratama',
                'phone_number' => '081234567890',
                'password_hash' => Hash::make('password'),
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@podiumsport.id'],
            [
                'full_name' => 'Admin Podium Sport',
                'phone_number' => '081298765432',
                'password_hash' => Hash::make('password'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        UserAddress::query()->firstOrCreate(
            [
                'user_id' => $customer->id,
                'label' => 'Rumah',
            ],
            [
                'recipient_name' => $customer->full_name,
                'phone_number' => $customer->phone_number,
                'full_address' => 'Jl. Atletik Raya No. 24, Kebayoran Baru',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12180',
                'is_default' => true,
            ]
        );

        $brands = collect([
            ['name' => 'Nike', 'logo_url' => null],
            ['name' => 'Adidas', 'logo_url' => null],
            ['name' => 'Yonex', 'logo_url' => null],
            ['name' => 'Specs', 'logo_url' => null],
        ])->mapWithKeys(fn (array $data): array => [
            $data['name'] => Brand::query()->firstOrCreate(['name' => $data['name']], $data),
        ]);

        $categories = collect([
            ['name' => 'Lari', 'slug' => 'lari', 'parent_id' => null],
            ['name' => 'Sepak Bola', 'slug' => 'sepak-bola', 'parent_id' => null],
            ['name' => 'Badminton', 'slug' => 'badminton', 'parent_id' => null],
            ['name' => 'Gym', 'slug' => 'gym', 'parent_id' => null],
        ])->mapWithKeys(fn (array $data): array => [
            $data['slug'] => Category::query()->firstOrCreate(['slug' => $data['slug']], $data),
        ]);

        $subLari = Category::query()->firstOrCreate(
            ['slug' => 'sepatu-lari'],
            ['name' => 'Sepatu Lari', 'parent_id' => $categories['lari']->id]
        );

        $catalog = [
            // YONEX — Badminton
            [
                'category_id' => $categories['badminton']->id,
                'brand_id' => $brands['Yonex']->id,
                'name' => 'Yonex Astrox Smash Carbon',
                'slug' => 'yonex-astrox-smash-carbon',
                'description' => 'Raket badminton isometric head-heavy berbahan High Modulus Graphite untuk smash bertenaga dan kontrol presisi.',
                'gender_target' => GenderTarget::Unisex,
                'base_price' => 1450000,
                'image_url' => '/images/products/yonex-astrox-smash-carbon.jpg',
                'variants' => [
                    ['sku' => 'YN-AST-4UG5-BLU', 'size' => '4U-G5', 'color' => 'Biru Perak', 'image_url' => '/images/products/yonex-astrox-smash-carbon.jpg', 'material_or_spec' => 'Carbon Graphite', 'price_override' => 1450000, 'stock_quantity' => 10, 'weight_gram' => 350],
                    ['sku' => 'YN-AST-3UG5-RED', 'size' => '3U-G5', 'color' => 'Merah Hitam', 'image_url' => '/images/products/yonex-astrox-smash-red.jpg', 'material_or_spec' => 'Carbon Pro Tension', 'price_override' => 1520000, 'stock_quantity' => 8, 'weight_gram' => 360],
                ],
            ],
            [
                'category_id' => $categories['badminton']->id,
                'brand_id' => $brands['Yonex']->id,
                'name' => 'Yonex Power Cushion Mach 3',
                'slug' => 'yonex-mach-3-shoes',
                'description' => 'Sepatu court badminton dengan teknologi TruShape & Power Cushion, outsole karet non-marking anti-slip.',
                'gender_target' => GenderTarget::Unisex,
                'base_price' => 1150000,
                'image_url' => '/images/products/yonex-mach-3-shoes.jpg',
                'variants' => [
                    ['sku' => 'YN-MCH3-40-WHT', 'size' => '40', 'color' => 'Putih Teal', 'image_url' => '/images/products/yonex-mach-3-shoes.jpg', 'material_or_spec' => 'Non-Marking Rubber', 'price_override' => 1150000, 'stock_quantity' => 11, 'weight_gram' => 580],
                    ['sku' => 'YN-MCH3-41-WHT', 'size' => '41', 'color' => 'Putih Teal', 'image_url' => '/images/products/yonex-mach-3-shoes.jpg', 'material_or_spec' => 'Non-Marking Rubber', 'price_override' => 1150000, 'stock_quantity' => 9, 'weight_gram' => 590],
                    ['sku' => 'YN-MCH3-42-BLK', 'size' => '42', 'color' => 'Hitam Merah', 'image_url' => '/images/products/yonex-mach-3-black.jpg', 'material_or_spec' => 'Non-Marking Pro', 'price_override' => 1190000, 'stock_quantity' => 14, 'weight_gram' => 600],
                ],
            ],
            [
                'category_id' => $categories['badminton']->id,
                'brand_id' => $brands['Yonex']->id,
                'name' => 'Yonex Court Pro Skirt',
                'slug' => 'yonex-court-skirt-pink',
                'description' => 'Rok olahraga badminton wanita berbahan quick-dry ringan dengan celana dalam built-in yang nyaman bergerak.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 429000,
                'image_url' => '/images/products/yonex-court-skirt-pink.jpg',
                'variants' => [
                    ['sku' => 'YN-SKT-S-PNK', 'size' => 'S', 'color' => 'Dusty Pink', 'image_url' => '/images/products/yonex-court-skirt-pink.jpg', 'material_or_spec' => 'VeryCool Dry', 'price_override' => 429000, 'stock_quantity' => 16, 'weight_gram' => 210],
                    ['sku' => 'YN-SKT-M-PNK', 'size' => 'M', 'color' => 'Dusty Pink', 'image_url' => '/images/products/yonex-court-skirt-pink.jpg', 'material_or_spec' => 'VeryCool Dry', 'price_override' => 429000, 'stock_quantity' => 12, 'weight_gram' => 220],
                    ['sku' => 'YN-SKT-L-NVY', 'size' => 'L', 'color' => 'Navy Putih', 'image_url' => '/images/products/yonex-court-skirt-navy.jpg', 'material_or_spec' => 'VeryCool Dry', 'price_override' => 449000, 'stock_quantity' => 10, 'weight_gram' => 235],
                ],
            ],

            // ADIDAS — Lari & Gym
            [
                'category_id' => $subLari->id,
                'brand_id' => $brands['Adidas']->id,
                'name' => 'Adidas Adizero SL2',
                'slug' => 'adidas-adizero-sl2-black',
                'description' => 'Sepatu lari ringan dengan bantalan Lightstrike Pro responsif untuk latihan tempo hingga race day.',
                'gender_target' => GenderTarget::Men,
                'base_price' => 1950000,
                'image_url' => '/images/products/adidas-adizero-sl2-black.jpg',
                'variants' => [
                    ['sku' => 'AD-SL2-41-BLK', 'size' => '41', 'color' => 'Hitam Putih', 'image_url' => '/images/products/adidas-adizero-sl2-black.jpg', 'material_or_spec' => 'Lightstrike Pro', 'price_override' => 1950000, 'stock_quantity' => 10, 'weight_gram' => 540],
                    ['sku' => 'AD-SL2-42-BLK', 'size' => '42', 'color' => 'Hitam Putih', 'image_url' => '/images/products/adidas-adizero-sl2-black.jpg', 'material_or_spec' => 'Lightstrike Pro', 'price_override' => 1950000, 'stock_quantity' => 15, 'weight_gram' => 560],
                    ['sku' => 'AD-SL2-43-NVY', 'size' => '43', 'color' => 'Biru Putih', 'image_url' => '/images/products/adidas-adizero-sl2-navy.jpg', 'material_or_spec' => 'Lightstrike Pro', 'price_override' => 1999000, 'stock_quantity' => 9, 'weight_gram' => 580],
                ],
            ],
            [
                'category_id' => $subLari->id,
                'brand_id' => $brands['Adidas']->id,
                'name' => 'Adidas Runfalcon 5',
                'slug' => 'adidas-runfalcon-pink',
                'description' => 'Sepatu lari wanita dengan midsole Cloudfoam empuk dan upper mesh sirkulasi udara tinggi.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 899000,
                'image_url' => '/images/products/adidas-runfalcon-pink.jpg',
                'variants' => [
                    ['sku' => 'AD-RF5-37-PNK', 'size' => '37', 'color' => 'Pastel Pink', 'image_url' => '/images/products/adidas-runfalcon-pink.jpg', 'material_or_spec' => 'Cloudfoam Mesh', 'price_override' => 899000, 'stock_quantity' => 14, 'weight_gram' => 500],
                    ['sku' => 'AD-RF5-38-PNK', 'size' => '38', 'color' => 'Pastel Pink', 'image_url' => '/images/products/adidas-runfalcon-pink.jpg', 'material_or_spec' => 'Cloudfoam Mesh', 'price_override' => 899000, 'stock_quantity' => 18, 'weight_gram' => 510],
                    ['sku' => 'AD-RF5-39-BLU', 'size' => '39', 'color' => 'Biru Putih', 'image_url' => '/images/products/adidas-runfalcon-blue.jpg', 'material_or_spec' => 'Cloudfoam Mesh', 'price_override' => 929000, 'stock_quantity' => 11, 'weight_gram' => 525],
                ],
            ],
            [
                'category_id' => $categories['gym']->id,
                'brand_id' => $brands['Adidas']->id,
                'name' => 'Adidas Club 3-Stripes Skort Pink',
                'slug' => 'adidas-club-skort-pink',
                'description' => 'Skort latihan & tenis wanita berbahan AEROREADY sejuk dengan 3-Stripes ikonik dan short inner.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 549000,
                'image_url' => '/images/products/adidas-club-skort-pink.jpg',
                'variants' => [
                    ['sku' => 'AD-SKP-S-PNK', 'size' => 'S', 'color' => 'Pink Merah', 'image_url' => '/images/products/adidas-club-skort-pink.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 549000, 'stock_quantity' => 15, 'weight_gram' => 230],
                    ['sku' => 'AD-SKP-M-PNK', 'size' => 'M', 'color' => 'Pink Merah', 'image_url' => '/images/products/adidas-club-skort-pink.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 549000, 'stock_quantity' => 12, 'weight_gram' => 240],
                    ['sku' => 'AD-SKP-L-BLK', 'size' => 'L', 'color' => 'Hitam Putih', 'image_url' => '/images/products/adidas-club-skort-black.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 569000, 'stock_quantity' => 9, 'weight_gram' => 255],
                ],
            ],
            [
                'category_id' => $categories['gym']->id,
                'brand_id' => $brands['Adidas']->id,
                'name' => 'Adidas Club 3-Stripes Skort Black',
                'slug' => 'adidas-club-skort-black',
                'description' => 'Skort training wanita warna hitam klasik dengan karet pinggang elastis dan sirkulasi udara optimal.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 549000,
                'image_url' => '/images/products/adidas-club-skort-black.jpg',
                'variants' => [
                    ['sku' => 'AD-SKB-S-BLK', 'size' => 'S', 'color' => 'Hitam Putih', 'image_url' => '/images/products/adidas-club-skort-black.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 549000, 'stock_quantity' => 18, 'weight_gram' => 230],
                    ['sku' => 'AD-SKB-M-BLK', 'size' => 'M', 'color' => 'Hitam Putih', 'image_url' => '/images/products/adidas-club-skort-black.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 549000, 'stock_quantity' => 14, 'weight_gram' => 240],
                    ['sku' => 'AD-SKB-L-PNK', 'size' => 'L', 'color' => 'Pink Merah', 'image_url' => '/images/products/adidas-club-skort-pink.jpg', 'material_or_spec' => 'AEROREADY', 'price_override' => 569000, 'stock_quantity' => 10, 'weight_gram' => 250],
                ],
            ],

            // NIKE — Lari & Gym
            [
                'category_id' => $categories['lari']->id,
                'brand_id' => $brands['Nike']->id,
                'name' => 'Nike Dri-FIT Element Half-Zip',
                'slug' => 'nike-element-halfzip-black',
                'description' => 'Atasan lari lengan panjang dengan ritsleting setengah dada dan kain Dri-FIT penyerap keringat.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 799000,
                'image_url' => '/images/products/nike-element-halfzip-black.jpg',
                'variants' => [
                    ['sku' => 'NK-ELM-S-BLK', 'size' => 'S', 'color' => 'Hitam', 'image_url' => '/images/products/nike-element-halfzip-black.jpg', 'material_or_spec' => 'Dri-FIT Knit', 'price_override' => 799000, 'stock_quantity' => 20, 'weight_gram' => 260],
                    ['sku' => 'NK-ELM-M-BLK', 'size' => 'M', 'color' => 'Hitam', 'image_url' => '/images/products/nike-element-halfzip-black.jpg', 'material_or_spec' => 'Dri-FIT Knit', 'price_override' => 799000, 'stock_quantity' => 16, 'weight_gram' => 270],
                    ['sku' => 'NK-ELM-L-NVY', 'size' => 'L', 'color' => 'Navy Gelap', 'image_url' => '/images/products/nike-element-halfzip-navy.jpg', 'material_or_spec' => 'Dri-FIT Knit', 'price_override' => 829000, 'stock_quantity' => 12, 'weight_gram' => 285],
                ],
            ],
            [
                'category_id' => $categories['lari']->id,
                'brand_id' => $brands['Nike']->id,
                'name' => 'Nike Swift Dri-FIT Running Jacket',
                'slug' => 'nike-swift-jacket-lavender',
                'description' => 'Jaket lari full-zip ringan dengan detail reflektif dan potongan ergonomis untuk latihan pagi atau malam.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 1199000,
                'image_url' => '/images/products/nike-swift-jacket-lavender.jpg',
                'variants' => [
                    ['sku' => 'NK-SWF-S-LAV', 'size' => 'S', 'color' => 'Lavender', 'image_url' => '/images/products/nike-swift-jacket-lavender.jpg', 'material_or_spec' => 'Dri-FIT Woven', 'price_override' => 1199000, 'stock_quantity' => 11, 'weight_gram' => 310],
                    ['sku' => 'NK-SWF-M-LAV', 'size' => 'M', 'color' => 'Lavender', 'image_url' => '/images/products/nike-swift-jacket-lavender.jpg', 'material_or_spec' => 'Dri-FIT Woven', 'price_override' => 1199000, 'stock_quantity' => 9, 'weight_gram' => 320],
                    ['sku' => 'NK-SWF-L-BLK', 'size' => 'L', 'color' => 'Hitam', 'image_url' => '/images/products/nike-swift-jacket-black.jpg', 'material_or_spec' => 'Dri-FIT Woven', 'price_override' => 1249000, 'stock_quantity' => 8, 'weight_gram' => 335],
                ],
            ],
            [
                'category_id' => $subLari->id,
                'brand_id' => $brands['Nike']->id,
                'name' => 'Nike Star Runner 4',
                'slug' => 'nike-star-runner-black',
                'description' => 'Sepatu lari anak & remaja dengan bantalan empuk fleksibel serta upper mesh tahan lama.',
                'gender_target' => GenderTarget::Kids,
                'base_price' => 679000,
                'image_url' => '/images/products/nike-star-runner-black.jpg',
                'variants' => [
                    ['sku' => 'NK-STR-34-BLK', 'size' => '34', 'color' => 'Hitam Pink', 'image_url' => '/images/products/nike-star-runner-black.jpg', 'material_or_spec' => 'Soft Cushion Foam', 'price_override' => 679000, 'stock_quantity' => 15, 'weight_gram' => 400],
                    ['sku' => 'NK-STR-35-BLK', 'size' => '35', 'color' => 'Hitam Pink', 'image_url' => '/images/products/nike-star-runner-black.jpg', 'material_or_spec' => 'Soft Cushion Foam', 'price_override' => 699000, 'stock_quantity' => 17, 'weight_gram' => 420],
                    ['sku' => 'NK-STR-36-BLU', 'size' => '36', 'color' => 'Hitam Biru', 'image_url' => '/images/products/nike-star-runner-blue.jpg', 'material_or_spec' => 'Soft Cushion Foam', 'price_override' => 699000, 'stock_quantity' => 14, 'weight_gram' => 440],
                ],
            ],
            [
                'category_id' => $subLari->id,
                'brand_id' => $brands['Nike']->id,
                'name' => 'Nike Downshifter 13',
                'slug' => 'nike-downshifter-lilac',
                'description' => 'Sepatu lari wanita bernuansa modern dengan pita pengunci midfoot dan outsole karet traksi tinggi.',
                'gender_target' => GenderTarget::Women,
                'base_price' => 929000,
                'image_url' => '/images/products/nike-downshifter-lilac.jpg',
                'variants' => [
                    ['sku' => 'NK-DWN-37-LIL', 'size' => '37', 'color' => 'Lilac Putih', 'image_url' => '/images/products/nike-downshifter-lilac.jpg', 'material_or_spec' => 'Recycled Mesh', 'price_override' => 929000, 'stock_quantity' => 13, 'weight_gram' => 495],
                    ['sku' => 'NK-DWN-38-LIL', 'size' => '38', 'color' => 'Lilac Putih', 'image_url' => '/images/products/nike-downshifter-lilac.jpg', 'material_or_spec' => 'Recycled Mesh', 'price_override' => 949000, 'stock_quantity' => 15, 'weight_gram' => 510],
                    ['sku' => 'NK-DWN-39-BLU', 'size' => '39', 'color' => 'Biru Putih', 'image_url' => '/images/products/nike-downshifter-blue.jpg', 'material_or_spec' => 'Recycled Mesh', 'price_override' => 949000, 'stock_quantity' => 12, 'weight_gram' => 520],
                ],
            ],
            [
                'category_id' => $categories['gym']->id,
                'brand_id' => $brands['Nike']->id,
                'name' => 'Nike Metcon Training 9',
                'slug' => 'nike-metcon-training-9',
                'description' => 'Sepatu latihan beban dan cross-training dengan tumit stabil serta rope wrap tahan gesekan.',
                'gender_target' => GenderTarget::Unisex,
                'base_price' => 1999000,
                'image_url' => '/images/products/nike-metcon-training-9.jpg',
                'variants' => [
                    ['sku' => 'NK-MET-41-BLK', 'size' => '41', 'color' => 'Hitam Abu', 'image_url' => '/images/products/nike-metcon-training-9.jpg', 'material_or_spec' => 'Hyperlift Plate', 'price_override' => 1999000, 'stock_quantity' => 9, 'weight_gram' => 720],
                    ['sku' => 'NK-MET-42-GRY', 'size' => '42', 'color' => 'Hitam Abu', 'image_url' => '/images/products/nike-metcon-training-9.jpg', 'material_or_spec' => 'Hyperlift Plate', 'price_override' => 1999000, 'stock_quantity' => 11, 'weight_gram' => 740],
                    ['sku' => 'NK-MET-43-RED', 'size' => '43', 'color' => 'Merah Hitam', 'image_url' => '/images/products/nike-metcon-training-red.jpg', 'material_or_spec' => 'Hyperlift Plate', 'price_override' => 2049000, 'stock_quantity' => 8, 'weight_gram' => 760],
                ],
            ],

            // SPECS — Sepak Bola
            [
                'category_id' => $categories['sepak-bola']->id,
                'brand_id' => $brands['Specs']->id,
                'name' => 'Specs Lightspeed Reborn FG',
                'slug' => 'specs-lightspeed-reborn-fg',
                'description' => 'Sepatu sepak bola ringan dengan outsole traksi tinggi dan upper sintetis presisi.',
                'gender_target' => GenderTarget::Men,
                'base_price' => 629000,
                'image_url' => '/images/products/specs-lightspeed-reborn-fg.jpg',
                'variants' => [
                    ['sku' => 'SP-LSR-41-RED', 'size' => '41', 'color' => 'Merah Hitam', 'image_url' => '/images/products/specs-lightspeed-reborn-fg.jpg', 'material_or_spec' => 'Firm Ground', 'price_override' => 629000, 'stock_quantity' => 16, 'weight_gram' => 560],
                    ['sku' => 'SP-LSR-42-RED', 'size' => '42', 'color' => 'Merah Hitam', 'image_url' => '/images/products/specs-lightspeed-reborn-fg.jpg', 'material_or_spec' => 'Firm Ground', 'price_override' => 649000, 'stock_quantity' => 20, 'weight_gram' => 580],
                    ['sku' => 'SP-LSR-43-BLU', 'size' => '43', 'color' => 'Biru Elektrik', 'image_url' => '/images/products/specs-lightspeed-reborn-blue.jpg', 'material_or_spec' => 'Firm Ground', 'price_override' => 679000, 'stock_quantity' => 12, 'weight_gram' => 590],
                ],
            ],
        ];

        $activeSlugs = collect($catalog)->pluck('slug')->all();

        Product::query()
            ->whereNotIn('slug', $activeSlugs)
            ->whereDoesntHave('variants.orderItems')
            ->delete();

        foreach ($catalog as $item) {
            $variants = $item['variants'];
            $imageUrl = $item['image_url'];
            unset($item['variants'], $item['image_url']);

            $product = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true])
            );

            ProductImage::query()->updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 1],
                [
                    'image_url' => $imageUrl,
                    'is_primary' => true,
                ]
            );

            $extraImages = collect($variants)
                ->pluck('image_url')
                ->filter()
                ->reject(fn (string $url): bool => $url === $imageUrl)
                ->unique()
                ->values();

            foreach ($extraImages as $idx => $extraUrl) {
                ProductImage::query()->updateOrCreate(
                    ['product_id' => $product->id, 'sort_order' => $idx + 2],
                    [
                        'image_url' => $extraUrl,
                        'is_primary' => false,
                    ]
                );
            }

            $keptSkus = collect($variants)->pluck('sku')->all();
            ProductVariant::query()
                ->where('product_id', $product->id)
                ->whereNotIn('sku', $keptSkus)
                ->whereDoesntHave('orderItems')
                ->delete();

            foreach ($variants as $variantData) {
                $variantImage = $variantData['image_url'] ?? $imageUrl;
                ProductVariant::query()->updateOrCreate(
                    ['sku' => $variantData['sku']],
                    array_merge($variantData, [
                        'product_id' => $product->id,
                        'image_url' => $variantImage,
                    ])
                );
            }
        }

        Voucher::query()->updateOrCreate(
            ['code' => 'SPORT10'],
            [
                'discount_type' => DiscountType::Percentage,
                'discount_value' => 10,
                'min_purchase' => 300000,
                'usage_limit' => 500,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addMonths(6),
            ]
        );

        Voucher::query()->updateOrCreate(
            ['code' => 'ONGKIR25K'],
            [
                'discount_type' => DiscountType::FixedAmount,
                'discount_value' => 25000,
                'min_purchase' => 200000,
                'usage_limit' => 500,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addMonths(6),
            ]
        );

        // Seed verified customer reviewers & authentic product ratings on every active product
        $reviewerOne = User::query()->updateOrCreate(
            ['email' => 'nadia@podiumsport.id'],
            [
                'full_name' => 'Nadia Putri',
                'phone_number' => '081355667788',
                'password_hash' => Hash::make('password'),
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
            ]
        );

        $reviewerTwo = User::query()->updateOrCreate(
            ['email' => 'bima@podiumsport.id'],
            [
                'full_name' => 'Bima Saputra',
                'phone_number' => '081399887766',
                'password_hash' => Hash::make('password'),
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
            ]
        );

        $seededProducts = Product::query()->where('is_active', true)->get();
        $reviewComments = [
            'Kualitas original 100%, warna sesuai foto produk dan sangat nyaman dipakai latihan!',
            'Pengiriman cepat dengan JNE, ukuran pas dan bahan adem saat dipakai.',
            'Finishing rapi, grip mantap, sangat sepadan untuk pemakaian rutin.',
        ];

        foreach ($seededProducts as $index => $seededProduct) {
            Review::query()->updateOrCreate(
                [
                    'user_id' => $reviewerOne->id,
                    'product_id' => $seededProduct->id,
                    'order_id' => null,
                ],
                [
                    'rating' => 5,
                    'comment' => $reviewComments[$index % count($reviewComments)],
                ]
            );

            Review::query()->updateOrCreate(
                [
                    'user_id' => $reviewerTwo->id,
                    'product_id' => $seededProduct->id,
                    'order_id' => null,
                ],
                [
                    'rating' => $index % 3 === 0 ? 4 : 5,
                    'comment' => $reviewComments[($index + 1) % count($reviewComments)],
                ]
            );
        }
    }
}
