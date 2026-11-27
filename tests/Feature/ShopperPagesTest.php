<?php

use App\Models\User;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Address;
use Modules\CustomerModule\Models\Role;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Models\CartItem;
use Modules\OrderModule\Models\Order;

function shopperWithRole(): User
{
    $customer = User::factory()->create();
    $role = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Customer']);
    $customer->roles()->attach($role);

    return $customer;
}

it('searches and filters the public catalog by product name and category', function () {
    $category = Category::factory()->create(['name' => 'Kaos']);
    $matchingProduct = Product::factory()->create(['name' => 'Kaos Basic']);
    $matchingProduct->categories()->attach($category);
    $otherProduct = Product::factory()->create(['name' => 'Kemeja Linen']);

    $this->get(route('products.index', ['search' => 'Kaos', 'category' => $category->id]))
        ->assertOk()
        ->assertSee('Kaos Basic')
        ->assertDontSee('Kemeja Linen');
});

it('renders the product detail and customer cart pages', function () {
    $customer = shopperWithRole();
    $product = Product::factory()->create(['name' => 'Kaos Detail']);
    CartItem::factory()->for($customer)->for($product)->create(['quantity' => 2]);

    $this->get(route('products.show', $product))->assertOk()->assertSee('Kaos Detail');
    $this->actingAs($customer)->get(route('cart.index'))->assertOk()->assertSee('Kaos Detail');
});

it('renders checkout with the customers addresses and simulated payment options', function () {
    $customer = shopperWithRole();
    $address = Address::factory()->for($customer)->create(['is_default' => true]);
    $product = Product::factory()->create();
    CartItem::factory()->for($customer)->for($product)->create();

    $this->actingAs($customer)->get(route('checkout.create'))
        ->assertOk()
        ->assertSee($address->address_line)
        ->assertSee('bank_transfer')
        ->assertSee('e_wallet')
        ->assertSee('cash_on_delivery');
});

it('renders a customers order tracking details', function () {
    $customer = shopperWithRole();
    $order = Order::create([
        'user_id' => $customer->id,
        'order_number' => 'ORD-TRACK-001',
        'total_amount' => '59.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'e_wallet',
        'ordered_at' => now(),
    ]);

    $this->actingAs($customer)->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('ORD-TRACK-001')
        ->assertSee('menunggu pembayaran')
        ->assertSee('e wallet');
});

it('renders admin category and incoming order management pages', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    $category = Category::factory()->create(['name' => 'Outerwear']);
    $order = Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-ADMIN-001',
        'total_amount' => '79.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk()->assertSee('Outerwear');
    $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk()->assertSee('ORD-ADMIN-001');
    $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee('Lanjutkan status');
    $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Edit Kategori');
});
