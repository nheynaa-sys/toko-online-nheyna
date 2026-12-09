<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_admin_dashboard_and_user_to_home_on_login(): void
    {
        $admin = User::factory()->admin()->create(['password_hash' => 'secret123']);
        $customer = User::factory()->create(['password_hash' => 'secret123']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'secret123',
        ])->assertRedirect(route('home'));
    }

    public function test_login_page_has_centered_logo_password_eye_toggle_and_no_demo_box(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('flex justify-center');
        $response->assertSee('data-toggle-password="password"', false);
        $response->assertDontSee('Akun Demo (Seeder)');
    }

    public function test_customer_cannot_access_admin_panel_routes(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        $this->actingAs($customer)
            ->get(route('admin.products.index'))
            ->assertStatus(403);
    }

    public function test_admin_can_view_sidebar_and_manage_products_vouchers_and_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $brand = Brand::query()->create(['name' => 'Nike']);
        $category = Category::query()->create(['name' => 'Lari', 'slug' => 'lari']);

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Sidebar Admin');
        $dashboard->assertSee('Produk & Varian');
        $dashboard->assertSee('Kategori & Brand');
        $dashboard->assertSee('Pesanan & Resi');
        $dashboard->assertSee('Voucher Promo');
        $dashboard->assertSee('Pengguna & Ulasan');

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Nike Vaporfly Next',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'gender_target' => 'unisex',
            'base_price' => 3200000,
            'sku' => 'NK-VAP-42',
            'size' => '42',
            'color' => 'Merah',
            'material_or_spec' => 'Carbon Plate',
            'stock_quantity' => 8,
            'weight_gram' => 450,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['name' => 'Nike Vaporfly Next']);
        $this->assertDatabaseHas('product_variants', ['sku' => 'NK-VAP-42', 'stock_quantity' => 8]);

        $createdProduct = Product::query()->where('name', 'Nike Vaporfly Next')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.products.variants.store', $createdProduct), [
            'sku' => 'NK-VAP-43',
            'size' => '43',
            'color' => 'Merah',
            'material_or_spec' => 'Carbon Plate',
            'price_override' => 3300000,
            'stock_quantity' => 6,
            'weight_gram' => 460,
        ])->assertRedirect();

        $this->assertDatabaseHas('product_variants', ['sku' => 'NK-VAP-43', 'stock_quantity' => 6]);

        $this->actingAs($admin)->post(route('admin.vouchers.store'), [
            'code' => 'PODIUM20',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_purchase' => 500000,
        ])->assertRedirect();

        $this->assertTrue(Voucher::query()->where('code', 'PODIUM20')->exists());

        $this->actingAs($admin)->patch(route('admin.users.role', $customer), [
            'role' => UserRole::Admin->value,
        ])->assertRedirect();

        $this->assertSame(UserRole::Admin, $customer->fresh()->role);
    }

    public function test_admin_can_create_edit_and_delete_users_and_manage_profiles(): void
    {
        $admin = User::factory()->admin()->create(['password_hash' => 'oldpass123']);
        $member = User::factory()->create(['password_hash' => 'oldpass123']);

        // Sidebar toggle markup check
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('id="admin-sidebar-toggle"', false)
            ->assertSee('id="admin-sidebar-inner-toggle"', false)
            ->assertSee('lg:sticky lg:top-0 lg:h-screen', false)
            ->assertSee('data-collapsed="false"', false);

        // Create user
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'full_name' => 'Bima Pratama',
            'email' => 'bima@podiumsport.id',
            'phone_number' => '081122334455',
            'role' => UserRole::Customer->value,
            'password' => 'secret123',
        ])->assertRedirect();

        $created = User::query()->where('email', 'bima@podiumsport.id')->firstOrFail();
        $this->assertSame('Bima Pratama', $created->full_name);

        // Edit user
        $this->actingAs($admin)->patch(route('admin.users.update', $created), [
            'full_name' => 'Bima Sakti',
            'email' => 'bima@podiumsport.id',
            'phone_number' => '089988776655',
            'role' => UserRole::Admin->value,
            'password' => '',
        ])->assertRedirect();

        $this->assertSame('Bima Sakti', $created->fresh()->full_name);
        $this->assertSame(UserRole::Admin, $created->fresh()->role);

        // Delete user (and block self-delete)
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHasErrors('user');
        $this->actingAs($admin)->delete(route('admin.users.destroy', $created))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $created->id]);

        // Admin profile page & update
        $this->actingAs($admin)->get(route('admin.profile.edit'))->assertStatus(200)->assertSee('Profil Akun Admin');
        $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'full_name' => 'Admin Updated',
            'email' => $admin->email,
            'phone_number' => '081200001111',
        ])->assertRedirect();
        $this->assertSame('Admin Updated', $admin->fresh()->full_name);

        // User profile page & password update
        $this->actingAs($member)->get(route('profile.edit'))->assertStatus(200)->assertSee('Profil & Alamat Pengiriman');
        $this->actingAs($member)->patch(route('profile.password'), [
            'current_password' => 'oldpass123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass123', $member->fresh()->password_hash));
    }

    public function test_admin_can_crud_brands_and_is_blocked_from_deleting_brand_with_products(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::query()->create(['name' => 'Lari', 'slug' => 'lari']);
        $usedBrand = Brand::query()->create(['name' => 'Nike']);
        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $usedBrand->id,
            'name' => 'Nike Test Shoe',
            'slug' => 'nike-test-shoe',
            'base_price' => 950000,
            'is_active' => true,
        ]);

        // Read & modal markup check
        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee('data-edit-brand', false)
            ->assertSee('id="edit-brand-modal"', false);

        // Create
        $this->actingAs($admin)->post(route('admin.brands.store'), [
            'name' => 'Asics',
            'logo_url' => '/images/brands/asics.png',
        ])->assertRedirect();

        $asics = Brand::query()->where('name', 'Asics')->firstOrFail();
        $this->assertSame('/images/brands/asics.png', $asics->logo_url);

        // Update
        $this->actingAs($admin)->patch(route('admin.brands.update', $asics), [
            'name' => 'Asics Running',
            'logo_url' => '/images/brands/asics-pro.png',
        ])->assertRedirect();

        $this->assertSame('Asics Running', $asics->fresh()->name);
        $this->assertSame('/images/brands/asics-pro.png', $asics->fresh()->logo_url);

        // Delete (blocked when products exist, allowed when empty)
        $this->actingAs($admin)
            ->delete(route('admin.brands.destroy', $usedBrand))
            ->assertSessionHasErrors('brand');
        $this->assertDatabaseHas('brands', ['id' => $usedBrand->id]);

        $this->actingAs($admin)
            ->delete(route('admin.brands.destroy', $asics))
            ->assertRedirect();
        $this->assertDatabaseMissing('brands', ['id' => $asics->id]);
    }
}
