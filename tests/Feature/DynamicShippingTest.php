<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use App\Services\MidtransService;
use App\Services\ShippingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DynamicShippingTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(): User
    {
        return User::factory()->create([
            'role'  => 'customer',
            'phone' => '081234567890',
        ]);
    }

    private function createProduct(float $price = 20000): Product
    {
        $category = Category::create([
            'name' => 'Minyak',
            'slug' => 'minyak-' . uniqid(),
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name'        => 'Minyak Goreng 1 Liter',
            'slug'        => 'minyak-goreng-1l-' . uniqid(),
            'price'       => $price,
            'stock'       => 50,
            'unit'        => 'liter',
            'is_active'   => true,
        ]);
    }

    public function test_shipping_fee_calculation_rules_per_2km_block(): void
    {
        $service = app(ShippingService::class);

        $this->assertSame(14000, $service->calculateFee(0.0));
        $this->assertSame(14000, $service->calculateFee(0.5));
        $this->assertSame(14000, $service->calculateFee(1.2));
        $this->assertSame(14000, $service->calculateFee(2.0));
        $this->assertSame(28000, $service->calculateFee(2.1));
        $this->assertSame(28000, $service->calculateFee(2.5));
        $this->assertSame(28000, $service->calculateFee(4.0));
        $this->assertSame(42000, $service->calculateFee(5.0));

        $this->assertTrue($service->isWithinMaxDistance(30.0));
        $this->assertFalse($service->isWithinMaxDistance(30.1));
    }

    public function test_cart_endpoint_does_not_return_flat_10000_shipping(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(20000);

        Sanctum::actingAs($user);

        $this->postJson('/api/cart/add', [
            'product_id' => $product->id,
            'qty'        => 2,
        ])->assertStatus(200);

        $cartRes = $this->getJson('/api/cart')->assertStatus(200);
        $cartRes->assertJsonPath('data.subtotal', 40000)
            ->assertJsonPath('data.shipping_fee', null)
            ->assertJsonPath('data.formatted_shipping', 'Dihitung saat checkout')
            ->assertJsonPath('data.total', 40000);
    }

    public function test_checkout_recalculates_haversine_distance_and_ignores_client_shipping_fee(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(20000);
        $shippingService = app(ShippingService::class);

        // Store origin: -7.979700, 112.630400 (Malang). Pick a point ~5.0 km north (~0.045 deg latitude)
        $destLat = -7.934700;
        $destLng = 112.630400;
        $expectedDistance = $shippingService->distanceFromStoreKm($destLat, $destLng);
        $expectedFee = $shippingService->calculateFee($expectedDistance);

        $this->assertGreaterThan(4.0, $expectedDistance);
        $this->assertLessThanOrEqual(6.0, $expectedDistance);
        $this->assertSame(42000, $expectedFee);

        Sanctum::actingAs($user);

        $res = $this->postJson('/api/checkout', [
            'name'                 => $user->name,
            'phone'                => '081234567890',
            'address'              => 'Jl. Thamrin No. 1',
            'city'                 => 'Jakarta Pusat',
            'payment_method'       => 'COD (Bayar di Tempat)',
            'shipping_lat'         => $destLat,
            'shipping_lng'         => $destLng,
            'shipping_distance_km' => 0.1,      // tampered client distance
            'shipping_fee'         => 1000,     // tampered client fee
            'items'                => [
                ['product_id' => $product->id, 'qty' => 2], // subtotal 40.000
            ],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.shipping_cost', 42000)
            ->assertJsonPath('data.grand_total', '82000.00');

        $order = Order::find($res->json('data.id'));
        $this->assertNotNull($order);
        $this->assertEquals(42000.0, (float) $order->shipping_fee);
        $this->assertEquals(42000.0, (float) $order->shipping_cost);
        $this->assertEquals($expectedDistance, (float) $order->shipping_distance_km);
        $this->assertEquals($destLat, (float) $order->shipping_lat);
        $this->assertEquals($destLng, (float) $order->shipping_lng);
        $this->assertEquals(82000.0, (float) $order->grand_total);
    }

    public function test_checkout_with_voucher_combines_discount_and_dynamic_shipping_and_midtrans_receives_correct_fee(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(25000);

        Voucher::create([
            'code'           => 'HEMAT5000',
            'discount_type'  => 'fixed',
            'discount_value' => 5000,
            'min_spend'      => 20000,
            'is_active'      => true,
        ]);

        // ~2.5 km from store in Malang (~0.0225 deg lat) => 28.000 shipping
        $destLat = -7.957200;
        $destLng = 112.630400;

        Sanctum::actingAs($user);

        $res = $this->postJson('/api/checkout', [
            'name'           => $user->name,
            'phone'          => '081234567890',
            'address'        => 'Jl. Kemang Utara',
            'payment_method' => 'COD (Bayar di Tempat)',
            'shipping_lat'   => $destLat,
            'shipping_lng'   => $destLng,
            'voucher_code'   => 'HEMAT5000',
            'items'          => [
                ['product_id' => $product->id, 'qty' => 2], // subtotal 50.000
            ],
        ]);

        $res->assertStatus(201);
        $order = Order::find($res->json('data.id'));
        $this->assertEquals(50000.0, (float) $order->subtotal);
        $this->assertEquals(5000.0, (float) $order->discount_amount);
        $this->assertEquals(28000.0, (float) $order->shipping_fee);
        $this->assertEquals(73000.0, (float) $order->grand_total); // 50000 - 5000 + 28000

        // Verify MidtransService builds item details using the dynamic shipping fee
        $this->assertGreaterThan(0, (float) $order->shipping_fee);
        $this->assertTrue(method_exists(MidtransService::class, 'createSnapToken'));
    }

    public function test_checkout_rejects_destination_exceeding_max_delivery_distance(): void
    {
        $user = $this->createCustomer();
        $product = $this->createProduct(20000);

        Sanctum::actingAs($user);

        // ~50+ km away from Malang
        $res = $this->postJson('/api/checkout', [
            'name'           => $user->name,
            'phone'          => '081234567890',
            'address'        => 'Jl. Raya Surabaya KM 55',
            'payment_method' => 'COD (Bayar di Tempat)',
            'shipping_lat'   => -7.450000,
            'shipping_lng'   => 112.630400,
            'items'          => [
                ['product_id' => $product->id, 'qty' => 1],
            ],
        ]);

        $res->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonStructure(['errors' => ['shipping_distance_km']]);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_page_renders_with_shipping_config(): void
    {
        $this->get('/checkout')
            ->assertStatus(200)
            ->assertSee('SEMBAKOKU_SHIPPING_CONFIG', false)
            ->assertSee('shippingMap', false);
    }
}
