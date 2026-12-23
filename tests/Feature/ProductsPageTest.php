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

test('products page paginates the product resource collection', function (): void {
    $category = Category::factory()->create();

    Product::factory()
        ->for($category)
        ->count(13)
        ->create();

    $response = $this->get('/products');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page): Assert => $page
        ->component('Products')
        ->has('products.data', 12)
        ->has('products.meta.links')
        ->where('products.meta.current_page', 1)
        ->where('products.meta.per_page', 12)
        ->where('products.meta.last_page', 2)
        ->where('products.meta.total', 13)
        ->where('products.links.next', fn ($url): bool => is_string($url) && str_contains($url, 'page=2'))
    );

    $this->get('/products?page=2')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page): Assert => $page
            ->component('Products')
            ->has('products.data', 1)
            ->where('products.meta.current_page', 2)
            ->where('products.links.prev', fn ($url): bool => is_string($url) && str_contains($url, 'page=1'))
        );
});

test('products page exposes infinite scroll metadata for load more', function (): void {
    Product::factory()->count(13)->create();

    $response = $this->get('/products');

    $response->assertSuccessful();

    $page = json_decode(json_encode($response->viewData('page')), true);

    expect($page['props']['products']['meta']['per_page'])->toBe(12)
        ->and($page['mergeProps'])->toContain('products.data')
        ->and($page['scrollProps']['products'])->toMatchArray([
            'pageName' => 'page',
            'currentPage' => 1,
            'nextPage' => 2,
            'previousPage' => null,
            'reset' => false,
        ]);
});

test('products page keeps sort selection without changing fixed order', function (): void {
    $category = Category::factory()->create();

    $products = Product::factory()
        ->for($category)
        ->count(3)
        ->create();

    $this->get('/products?sort=price_desc')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page): Assert => $page
            ->component('Products')
            ->has('products.data', 3)
            ->where('products.data.0.id', $products->first()->id)
            ->where('filters.sort', 'price_desc')
        );

    $this->get('/products?sort=unknown')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page): Assert => $page->where('filters.sort', 'popular'));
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
