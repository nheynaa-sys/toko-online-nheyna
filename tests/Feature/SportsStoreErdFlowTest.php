<?php

namespace Tests\Feature;

use App\Enums\DiscountType;
use App\Enums\GenderTarget;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SportsStoreErdFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_sports_store_erd_flow_from_cart_to_order_payment_shipment_and_review(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $address = UserAddress::query()->create([
            'user_id' => $user->id,
            'label' => 'GOR',
            'recipient_name' => $user->full_name,
            'phone_number' => '081234567890',
            'full_address' => 'Jl. Senayan No. 5',
            'city' => 'Jakarta Pusat',
            'postal_code' => '10270',
            'is_default' => true,
        ]);

        $brand = Brand::query()->create(['name' => 'Yonex']);
        $category = Category::query()->create(['name' => 'Badminton', 'slug' => 'badminton']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Yonex Astrox Smash Carbon',
            'slug' => 'yonex-astrox-smash-carbon',
            'description' => 'Raket carbon head-heavy.',
            'gender_target' => GenderTarget::Unisex,
            'base_price' => 1450000,
            'is_active' => true,
        ]);

        $variant = ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'YN-AST-4UG5',
            'size' => '4U-G5',
            'color' => 'Hitam',
            'material_or_spec' => 'Carbon',
            'price_override' => 1500000,
            'stock_quantity' => 5,
            'weight_gram' => 400,
        ]);

        Voucher::query()->create([
            'code' => 'SPORT10',
            'discount_type' => DiscountType::Percentage,
            'discount_value' => 10,
            'min_purchase' => 300000,
            'usage_limit' => 100,
        ]);

        $this->actingAs($user)
            ->post(route('cart.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $cart = Cart::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame(2, CartItem::query()->where('cart_id', $cart->id)->firstOrFail()->quantity);

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertStatus(200)
            ->assertSee('data-apply-voucher="SPORT10"', false)
            ->assertSee('data-checkout-address-radio', false);

        $checkoutResponse = $this->actingAs($user)->post(route('checkout.store'), [
            'address_id' => $address->id,
            'voucher_code' => 'SPORT10',
            'payment_method' => 'VA',
            'courier' => 'JNE',
            'service_type' => 'REG',
        ]);

        $order = Order::query()->firstOrFail();
        $checkoutResponse->assertRedirect(route('orders.show', $order));

        // 2 * 1,500,000 = 3,000,000 subtotal; weight = 800g -> 1kg JNE REG = 15,000; 10% discount = 300,000; final = 2,715,000
        $this->assertSame('3000000.00', (string) $order->subtotal_amount);
        $this->assertSame('15000.00', (string) $order->shipping_cost);
        $this->assertSame('300000.00', (string) $order->discount_amount);
        $this->assertSame('2715000.00', (string) $order->final_amount);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(3, $variant->fresh()->stock_quantity);
        $this->assertSame(0, CartItem::query()->where('cart_id', $cart->id)->count());

        // Payment record check & confirmation
        $this->assertSame(PaymentStatus::Unpaid, $order->payment->status);
        $this->actingAs($user)->post(route('orders.pay', $order))->assertRedirect();
        $this->assertSame(PaymentStatus::Paid, $order->payment->fresh()->status);
        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);

        // Shipment update via Admin
        $this->actingAs($admin)->patch(route('orders.status', $order), [
            'status' => OrderStatus::Shipped->value,
            'tracking_number' => 'JNE12345678',
        ])->assertRedirect();

        $this->assertSame(ShipmentStatus::InTransit, $order->shipment->fresh()->status);
        $this->assertSame('JNE12345678', $order->shipment->fresh()->tracking_number);

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertStatus(200)
            ->assertSee('JNE12345678')
            ->assertSee('data-copy-text="JNE12345678"', false);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => $order->order_number]))
            ->assertStatus(200)
            ->assertSee($order->order_number);

        // Verified buyer review
        $this->actingAs($user)->post(route('reviews.store', $product), [
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Tarikan smash mantap!',
        ])->assertRedirect();

        $this->assertSame(1, Review::query()->where('product_id', $product->id)->count());
    }
}
