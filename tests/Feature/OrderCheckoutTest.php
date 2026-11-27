<?php

use App\Models\User;
use Illuminate\Support\Facades\Event;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Address;
use Modules\CustomerModule\Models\Role;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Events\OrderCreated;
use Modules\OrderModule\Models\CartItem;
use Modules\OrderModule\Models\Order;

function orderCustomer(): User
{
    $customer = User::factory()->create();
    $role = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Customer']);
    $customer->roles()->attach($role);

    return $customer;
}

it('adds an available product to the customers cart', function () {
    $customer = orderCustomer();
    $product = Product::factory()->create(['stock' => 3]);

    $response = $this->actingAs($customer)->postJson('/cart/items', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response->assertCreated()->assertJsonPath('quantity', 2);
    $this->assertDatabaseHas('cart_items', [
        'user_id' => $customer->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});

it('updates only the current customers cart item', function () {
    $customer = orderCustomer();
    $product = Product::factory()->create();
    CartItem::factory()->for($customer)->for($product)->create(['quantity' => 1]);

    $response = $this->actingAs($customer)->patchJson("/cart/items/{$product->id}", [
        'quantity' => 4,
    ]);

    $response->assertOk()->assertJsonPath('quantity', 4);
    $this->assertDatabaseHas('cart_items', [
        'user_id' => $customer->id,
        'product_id' => $product->id,
        'quantity' => 4,
    ]);
});

it('removes a cart item owned by the current customer', function () {
    $customer = orderCustomer();
    $product = Product::factory()->create();
    CartItem::factory()->for($customer)->for($product)->create();

    $this->actingAs($customer)->deleteJson("/cart/items/{$product->id}")->assertNoContent();

    $this->assertDatabaseMissing('cart_items', [
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);
});

it('checks out cart items using locked stock and price snapshots', function () {
    Event::fake([OrderCreated::class]);
    $customer = orderCustomer();
    $address = Address::factory()->for($customer)->create();
    $product = Product::factory()->create([
        'price' => '119.99',
        'stock' => 5,
    ]);
    CartItem::factory()->for($customer)->for($product)->create(['quantity' => 2]);

    $response = $this->actingAs($customer)->postJson('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'bank_transfer',
    ]);

    $response->assertCreated()->assertJsonPath('status', 'menunggu_pembayaran');
    $order = Order::query()->with('items')->firstOrFail();
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'total_amount' => '239.98',
        'status' => 'menunggu_pembayaran',
        'payment_method' => 'bank_transfer',
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'price_at_purchase' => '119.99',
        'quantity' => 2,
        'subtotal' => '239.98',
    ]);
    $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    $this->assertDatabaseCount('cart_items', 0);
    Event::assertDispatched(OrderCreated::class);
});

it('rolls back checkout when requested quantity exceeds stock', function () {
    Event::fake([OrderCreated::class]);
    $customer = orderCustomer();
    $address = Address::factory()->for($customer)->create();
    $product = Product::factory()->create(['stock' => 1]);
    CartItem::factory()->for($customer)->for($product)->create(['quantity' => 2]);

    $response = $this->actingAs($customer)->postJson('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'bank_transfer',
    ]);

    $response->assertUnprocessable()->assertJsonPath('error', 'insufficient_stock');
    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
    $this->assertDatabaseHas('cart_items', [
        'user_id' => $customer->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
    Event::assertNotDispatched(OrderCreated::class);
});

it('allows admins to move an order to the next status', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    $order = Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-STATUS-001',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    $response = $this->actingAs($admin)->patchJson(
        "/admin/orders/{$order->id}/status",
        ['status' => OrderStatus::DiGudang->value]
    );

    $response->assertOk()->assertJsonPath('status', OrderStatus::DiGudang->value);
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => OrderStatus::DiGudang->value,
    ]);
    $this->assertDatabaseHas('order_status_histories', [
        'order_id' => $order->id,
        'status' => OrderStatus::DiGudang->value,
        'changed_by' => $admin->id,
    ]);
});

it('rejects skipping an order status', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    $order = Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-STATUS-002',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    $response = $this->actingAs($admin)->patchJson(
        "/admin/orders/{$order->id}/status",
        ['status' => OrderStatus::DiJalan->value]
    );

    $response->assertUnprocessable()->assertJsonValidationErrors('status');
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => OrderStatus::MenungguPembayaran->value,
    ]);
    $this->assertDatabaseMissing('order_status_histories', ['order_id' => $order->id]);
});

it('allows admins to progress each order status in sequence', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    $order = Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-STATUS-003',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    foreach ([OrderStatus::DiGudang, OrderStatus::DiJalan, OrderStatus::SudahSampai] as $status) {
        $this->actingAs($admin)->patchJson("/admin/orders/{$order->id}/status", [
            'status' => $status->value,
        ])->assertOk()->assertJsonPath('status', $status->value);
    }

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => OrderStatus::SudahSampai->value,
    ]);
    $this->assertDatabaseCount('order_status_histories', 3);
});

it('shows only the authenticated customers own order history', function () {
    $customer = orderCustomer();
    $anotherCustomer = orderCustomer();
    $ownOrder = Order::create([
        'user_id' => $customer->id,
        'order_number' => 'ORD-PRIVATE-001',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);
    $otherOrder = Order::create([
        'user_id' => $anotherCustomer->id,
        'order_number' => 'ORD-PRIVATE-002',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    $this->actingAs($customer)->getJson('/orders')->assertOk()->assertJsonFragment([
        'order_number' => $ownOrder->order_number,
    ])->assertJsonMissing([
        'order_number' => $otherOrder->order_number,
    ]);
    $this->actingAs($customer)->getJson("/orders/{$otherOrder->id}")->assertNotFound();
});
