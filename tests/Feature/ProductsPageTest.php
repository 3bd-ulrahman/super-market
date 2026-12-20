<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Product;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected home route still works', function (): void {
    $response = $this->get('/');

    $response->assertSuccessful();
});

test('products page can be rendered', function (): void {
    $category = Category::factory()->create([
        'name' => 'خضار وفاكهة',
        'slug' => 'fruits-vegetables',
    ]);

    Product::factory()
        ->for($category)
        ->count(3)
        ->create([
            'in_stock' => true,
        ]);

    $response = $this->get('/products');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page): Assert => $page
        ->component('Products')
        ->has('categories')
        ->has('filters')
        ->has('products.data', 3)
        ->where('products.meta.total', 3)
        ->where('filters.category', 'all')
        ->where('filters.q', '')
    );
});

test('products page can be filtered by category and search', function (): void {
    $vegetables = Category::factory()->create([
        'name' => 'خضار وفاكهة',
        'slug' => 'fruits-vegetables',
    ]);
    $dairy = Category::factory()->create([
        'name' => 'ألبان وبيض',
        'slug' => 'dairy-eggs',
    ]);

    Product::factory()->for($vegetables)->create([
        'name' => 'طماطم',
        'slug' => 'tomato',
        'barcode' => '1001',
    ]);
    Product::factory()->for($dairy)->create([
        'name' => 'لبن كامل الدسم',
        'slug' => 'full-cream-milk',
        'barcode' => '1002',
    ]);

    $response = $this->get('/products?category=fruits-vegetables&q=طماطم');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page): Assert => $page
        ->component('Products')
        ->has('products.data', 1)
        ->where('products.data.0.name', 'طماطم')
        ->where('filters.category', 'fruits-vegetables')
        ->where('filters.q', 'طماطم')
    );
});
