<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Address;
use Modules\CustomerModule\Models\Role;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Models\Order;

function customerWithRole(): User
{
    $customer = User::factory()->create();
    $role = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Customer']);
    $customer->roles()->attach($role);

    return $customer;
}

it('assigns the customer role during registration', function () {
    $response = $this->post('/register', [
        'name' => 'Pelanggan Baru',
        'email' => 'customer@example.com',
        'password' => 'password1234',
        'password_confirmation' => 'password1234',
    ]);

    $response->assertRedirect(route('dashboard'));
    $customer = User::query()->where('email', 'customer@example.com')->firstOrFail();
    expect($customer->roles()->where('slug', 'customer')->exists())->toBeTrue();
});

it('prevents a customer from entering admin product management', function () {
    $customer = User::factory()->create();
    $customer->roles()->attach(Role::create(['name' => 'Customer', 'slug' => 'customer']));

    $this->actingAs($customer)->get('/products/create')->assertForbidden();
    $this->actingAs($customer)->get('/admin/categories')->assertForbidden();
    $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
});

it('allows an admin to open the product management form', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));

    $this->actingAs($admin)->get('/products/create')->assertOk();
});

it('allows an admin to create a catalog category', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));

    $response = $this->actingAs($admin)->postJson('/categories', [
        'name' => 'Knitwear',
        'slug' => 'knitwear',
        'description' => 'Pakaian rajut',
    ]);

    $response->assertCreated()->assertJsonPath('slug', 'knitwear');
    $this->assertDatabaseHas('categories', [
        'name' => 'Knitwear',
        'slug' => 'knitwear',
    ]);
});

it('blocks admin accounts from customer-only routes', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));

    $this->actingAs($admin)->get('/cart')->assertForbidden();
    $this->actingAs($admin)->get('/addresses')->assertForbidden();
    $this->actingAs($admin)->get('/orders')->assertForbidden();
});

it('renders dashboard statistics for an admin', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    Product::factory()->create();
    Category::factory()->create();
    Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-STAT-NEW',
        'total_amount' => '100.00',
        'status' => OrderStatus::MenungguPembayaran,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);
    Order::create([
        'user_id' => $admin->id,
        'order_number' => 'ORD-STAT-DONE',
        'total_amount' => '100.00',
        'status' => OrderStatus::SudahSampai,
        'payment_method' => 'bank_transfer',
        'ordered_at' => now(),
    ]);

    $this->actingAs($admin)->get('/admin/dashboard')
        ->assertOk()
        ->assertSee('Total Produk')
        ->assertSee('Pesanan Baru')
        ->assertSee('Pesanan Selesai')
        ->assertViewHas('statistics', fn (array $statistics): bool => $statistics === [
            'totalProducts' => 1,
            'totalCategories' => 1,
            'newOrders' => 1,
            'completedOrders' => 1,
        ]);
});

it('creates an address owned by the authenticated customer', function () {
    $customer = customerWithRole();

    $response = $this->actingAs($customer)->postJson('/addresses', [
        'recipient_name' => 'Pelanggan',
        'phone' => '08123456789',
        'address_line' => 'Jalan Merdeka 10',
        'city' => 'Bandung',
        'province' => 'Jawa Barat',
        'postal_code' => '40111',
        'is_default' => true,
    ]);

    $response->assertCreated()->assertJsonPath('is_default', true);
    $this->assertDatabaseHas('addresses', [
        'user_id' => $customer->id,
        'address_line' => 'Jalan Merdeka 10',
        'is_default' => true,
    ]);
});

it('does not let a customer update another customers address', function () {
    $owner = customerWithRole();
    $otherCustomer = customerWithRole();
    $address = Address::factory()->for($owner)->create();

    $this->actingAs($otherCustomer)
        ->putJson("/addresses/{$address->id}", ['address_line' => 'Unauthorized change'])
        ->assertNotFound();

    $this->assertDatabaseHas('addresses', [
        'id' => $address->id,
        'address_line' => $address->address_line,
    ]);
});

it('seeds one admin, categories, and clothing products idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);
    $this->seed(\Database\Seeders\AdminUserSeeder::class);

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('roles', 2);
    $this->assertDatabaseCount('categories', 5);
    $this->assertDatabaseCount('products', 5);
    expect(User::query()->first()->roles()->where('slug', 'admin')->exists())->toBeTrue();
});
