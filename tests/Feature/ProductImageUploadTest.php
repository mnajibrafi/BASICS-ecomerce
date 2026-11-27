<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Role;

it('stores an admin uploaded product photo on the public products disk', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));

    $response = $this->actingAs($admin)->post('/products', [
        'name' => 'Blus Katun',
        'slug' => 'blus-katun',
        'sku' => 'BLUS-KATUN-001',
        'price' => '159000.00',
        'stock' => 4,
        'image' => UploadedFile::fake()->createWithContent(
            'blus.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j7dkAAAAASUVORK5CYII=')
        ),
    ]);

    $response->assertRedirect(route('products.index'));
    $product = Product::query()->where('slug', 'blus-katun')->firstOrFail();
    expect($product->image)->toStartWith('products/');
    Storage::disk('public')->assertExists($product->image);
});

it('rejects non-image product uploads', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));

    $response = $this->actingAs($admin)->from('/products/create')->post('/products', [
        'name' => 'Blus Katun',
        'slug' => 'blus-katun',
        'sku' => 'BLUS-KATUN-001',
        'price' => '159000.00',
        'stock' => 4,
        'image' => UploadedFile::fake()->create('payload.txt', 10, 'text/plain'),
    ]);

    $response->assertRedirect('/products/create')->assertSessionHasErrors('image');
    $this->assertDatabaseMissing('products', ['slug' => 'blus-katun']);
});

it('replaces an old photo when an admin updates a product', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    Storage::disk('public')->put('products/old-photo.png', 'old photo');
    $product = Product::factory()->create(['image' => 'products/old-photo.png']);

    $response = $this->actingAs($admin)->post("/products/{$product->id}", [
        '_method' => 'PUT',
        'image' => UploadedFile::fake()->createWithContent(
            'new-photo.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j7dkAAAAASUVORK5CYII=')
        ),
    ]);

    $response->assertRedirect(route('products.index'));
    $product->refresh();
    expect($product->image)->not->toBe('products/old-photo.png');
    Storage::disk('public')->assertMissing('products/old-photo.png');
    Storage::disk('public')->assertExists($product->image);
});

it('deletes a products photo when an admin deletes that product', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin']));
    Storage::disk('public')->put('products/remove-me.png', 'product photo');
    $product = Product::factory()->create(['image' => 'products/remove-me.png']);

    $this->actingAs($admin)->delete("/products/{$product->id}")->assertRedirect(route('products.index'));

    Storage::disk('public')->assertMissing('products/remove-me.png');
    $this->assertSoftDeleted('products', ['id' => $product->id]);
});
