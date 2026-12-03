<?php

namespace Tests\Feature;

use App\Mail\OrderNotificationMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role'           => 'customer',
            'phone'          => '081234567890',
            'notif_order'    => true,
            'notif_promo'    => true,
            'notif_reminder' => true,
            'notif_wa_email' => true,
        ], $overrides));
    }

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::create([
            'name' => 'Beras',
            'slug' => 'beras-' . uniqid(),
        ]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name'        => 'Beras Premium 5kg',
            'slug'        => 'beras-premium-5kg-' . uniqid(),
            'price'       => 75000,
            'stock'       => 50,
            'unit'        => 'sak',
            'is_active'   => true,
        ], $overrides));
    }

    public function test_notifications_endpoint_requires_authentication(): void
    {
        $this->getJson('/api/notifications')->assertStatus(401);
        $this->postJson('/api/notifications/test')->assertStatus(401);
        $this->postJson('/api/notifications/read-all')->assertStatus(401);
    }

    public function test_test_endpoint_sends_only_enabled_notification_types_and_blocks_disabled_ones(): void
    {
        Mail::fake();

        $user = $this->createCustomer([
            'notif_order'    => true,
            'notif_promo'    => false,
            'notif_reminder' => true,
            'notif_wa_email' => false,
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/notifications/test');
        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.sent_count', 2);

        $skipped = $response->json('data.skipped_types');
        $this->assertEqualsCanonicalizing(['promo', 'wa_email'], $skipped);

        Mail::assertNothingSent();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'order',
            'channel' => 'in_app',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'reminder',
            'channel' => 'in_app',
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'promo',
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'wa_email',
        ]);
    }

    public function test_test_endpoint_dispatches_all_four_types_including_email_and_whatsapp_when_enabled(): void
    {
        Mail::fake();
        Log::spy();

        $user = $this->createCustomer();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/notifications/test');
        $response->assertStatus(200)
            ->assertJsonPath('data.sent_count', 5)
            ->assertJsonPath('data.skipped_types', []);

        Mail::assertSent(OrderNotificationMail::class, function (OrderNotificationMail $mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        Log::shouldHaveReceived('info')
            ->withArgs(fn ($message) => str_contains((string) $message, '[WhatsApp Simulation]'))
            ->once();

        $this->assertDatabaseCount('user_notifications', 5);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'wa_email',
            'channel' => 'email',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type'    => 'wa_email',
            'channel' => 'whatsapp',
        ]);
    }

    public function test_checkout_triggers_order_and_wa_email_notifications_only_when_toggles_enabled(): void
    {
        Mail::fake();
        $product = $this->createProduct();

        // User with toggles ON
        $userOn = $this->createCustomer(['notif_order' => true, 'notif_wa_email' => true]);
        Sanctum::actingAs($userOn);

        $resOn = $this->postJson('/api/checkout', [
            'name'           => $userOn->name,
            'phone'          => '081211112222',
            'address'        => 'Jl. Merdeka No. 10',
            'payment_method' => 'COD (Bayar di Tempat)',
            'items'          => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ]);
        $resOn->assertStatus(201);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $userOn->id,
            'type'    => 'order',
            'channel' => 'in_app',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $userOn->id,
            'type'    => 'wa_email',
            'channel' => 'email',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $userOn->id,
            'type'    => 'wa_email',
            'channel' => 'whatsapp',
        ]);
        Mail::assertSent(OrderNotificationMail::class, 1);

        // User with toggles OFF
        $userOff = $this->createCustomer(['notif_order' => false, 'notif_wa_email' => false]);
        Sanctum::actingAs($userOff);

        $resOff = $this->postJson('/api/checkout', [
            'name'           => $userOff->name,
            'phone'          => '081233334444',
            'address'        => 'Jl. Sudirman No. 5',
            'payment_method' => 'COD (Bayar di Tempat)',
            'items'          => [
                ['product_id' => $product->id, 'qty' => 1],
            ],
        ]);
        $resOff->assertStatus(201);

        $this->assertSame(0, UserNotification::where('user_id', $userOff->id)->count());
        Mail::assertSent(OrderNotificationMail::class, 1); // still only 1 from userOn
    }

    public function test_payment_verification_and_admin_status_update_respect_user_preferences(): void
    {
        Mail::fake();

        $admin = $this->createCustomer(['role' => 'admin']);
        $customerOn = $this->createCustomer(['notif_order' => true, 'notif_wa_email' => true]);
        $customerOff = $this->createCustomer(['notif_order' => false, 'notif_wa_email' => false]);

        $orderOn = Order::create([
            'user_id'          => $customerOn->id,
            'order_code'       => 'SBK-TEST-001',
            'customer_name'    => $customerOn->name,
            'customer_phone'   => '081200001111',
            'shipping_address' => 'Jl. Melati 1',
            'subtotal'         => 75000,
            'shipping_fee'     => 10000,
            'grand_total'      => 85000,
            'payment_method'   => 'Transfer Bank',
            'payment_status'   => 'unpaid',
            'order_status'     => 'Menunggu Pembayaran',
            'tracking_number'  => 'SBKXTEST001',
            'courier_service'  => 'SembakoExpress Instant',
            'courier_name'     => 'Budi Santoso',
        ]);

        $orderOff = Order::create([
            'user_id'          => $customerOff->id,
            'order_code'       => 'SBK-TEST-002',
            'customer_name'    => $customerOff->name,
            'customer_phone'   => '081200002222',
            'shipping_address' => 'Jl. Melati 2',
            'subtotal'         => 75000,
            'shipping_fee'     => 10000,
            'grand_total'      => 85000,
            'payment_method'   => 'Transfer Bank',
            'payment_status'   => 'unpaid',
            'order_status'     => 'Menunggu Pembayaran',
            'tracking_number'  => 'SBKXTEST002',
        ]);

        Sanctum::actingAs($admin);

        // 1. Admin verifies payment
        $this->postJson("/api/admin/orders/{$orderOn->id}/verify-payment")->assertStatus(200);
        $this->postJson("/api/admin/orders/{$orderOff->id}/verify-payment")->assertStatus(200);

        $this->assertSame(3, UserNotification::where('user_id', $customerOn->id)->count());
        $this->assertSame(0, UserNotification::where('user_id', $customerOff->id)->count());

        // 2. Admin updates status to Dikirim
        $this->putJson("/api/admin/orders/{$orderOn->id}/status", [
            'order_status' => 'Dikirim',
        ])->assertStatus(200);

        $this->putJson("/api/admin/orders/{$orderOff->id}/status", [
            'order_status' => 'Dikirim',
        ])->assertStatus(200);

        $this->assertSame(6, UserNotification::where('user_id', $customerOn->id)->count());
        $this->assertSame(0, UserNotification::where('user_id', $customerOff->id)->count());

        Mail::assertSent(OrderNotificationMail::class, 2);
    }

    public function test_user_can_fetch_and_mark_notifications_as_read(): void
    {
        Mail::fake();

        $user = $this->createCustomer();
        $otherUser = $this->createCustomer();

        Sanctum::actingAs($user);
        $this->postJson('/api/notifications/test')->assertStatus(200);

        UserNotification::create([
            'user_id' => $otherUser->id,
            'type'    => 'promo',
            'title'   => 'Other user promo',
            'message' => 'Should stay unread',
            'channel' => 'in_app',
            'is_read' => false,
        ]);

        $listRes = $this->getJson('/api/notifications')->assertStatus(200);
        $listRes->assertJsonPath('data.unread_count', 5);
        $firstId = $listRes->json('data.items.0.id');

        // Mark single item as read
        $this->postJson("/api/notifications/{$firstId}/read")
            ->assertStatus(200)
            ->assertJsonPath('data.unread_count', 4);

        // Mark all as read
        $this->postJson('/api/notifications/read-all')
            ->assertStatus(200)
            ->assertJsonPath('data.unread_count', 0);

        $this->getJson('/api/notifications')
            ->assertStatus(200)
            ->assertJsonPath('data.unread_count', 0);

        // Other user's notification remains unread
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $otherUser->id,
            'is_read' => false,
        ]);
    }

    public function test_artisan_promo_and_reminder_commands_respect_user_toggles(): void
    {
        $userAllOn = $this->createCustomer(['notif_promo' => true, 'notif_reminder' => true]);
        $userPromoOnly = $this->createCustomer(['notif_promo' => true, 'notif_reminder' => false]);
        $userAllOff = $this->createCustomer(['notif_promo' => false, 'notif_reminder' => false]);

        $this->artisan('notifications:send-promo')->assertExitCode(0);
        $this->artisan('notifications:send-reminder')->assertExitCode(0);

        $this->assertDatabaseHas('user_notifications', ['user_id' => $userAllOn->id, 'type' => 'promo']);
        $this->assertDatabaseHas('user_notifications', ['user_id' => $userAllOn->id, 'type' => 'reminder']);

        $this->assertDatabaseHas('user_notifications', ['user_id' => $userPromoOnly->id, 'type' => 'promo']);
        $this->assertDatabaseMissing('user_notifications', ['user_id' => $userPromoOnly->id, 'type' => 'reminder']);

        $this->assertSame(0, UserNotification::where('user_id', $userAllOff->id)->count());
    }
}
