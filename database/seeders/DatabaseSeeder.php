<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        Role::updateOrCreate(
            ['slug' => 'customer'],
            ['name' => 'Customer', 'description' => 'Pelanggan']
        );

        $categories = [
            'kaos' => 'Kaos',
            'kemeja' => 'Kemeja',
            'outerwear' => 'Outerwear',
            'celana' => 'Celana',
            'aksesori' => 'Aksesori',
        ];

        foreach ($categories as $slug => $name) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => "Kategori {$name}", 'is_active' => true]
            );
        }

        $products = [
            ['name' => 'Kaos Basic', 'slug' => 'kaos-basic', 'sku' => 'BAJU-KAOS-001', 'price' => '79000.00', 'stock' => 40, 'category' => 'kaos'],
            ['name' => 'Kaos Oversize', 'slug' => 'kaos-oversize', 'sku' => 'BAJU-KAOS-002', 'price' => '99000.00', 'stock' => 25, 'category' => 'kaos'],
            ['name' => 'Kemeja Linen', 'slug' => 'kemeja-linen', 'sku' => 'BAJU-KEMEJA-001', 'price' => '189000.00', 'stock' => 18, 'category' => 'kemeja'],
            ['name' => 'Jaket Denim', 'slug' => 'jaket-denim', 'sku' => 'BAJU-OUTER-001', 'price' => '329000.00', 'stock' => 12, 'category' => 'outerwear'],
            ['name' => 'Celana Chino', 'slug' => 'celana-chino', 'sku' => 'BAJU-CELANA-001', 'price' => '219000.00', 'stock' => 20, 'category' => 'celana'],
        ];

        foreach ($products as $attributes) {
            $categorySlug = $attributes['category'];
            unset($attributes['category']);
            $product = Product::updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes + ['description' => "Produk {$attributes['name']}", 'is_active' => true]
            );
            $product->categories()->sync([
                Category::where('slug', $categorySlug)->value('id') => ['added_at' => now()],
            ]);
        }
    }
}
