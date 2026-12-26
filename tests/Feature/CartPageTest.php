<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('guest cart page renders an empty cart', function (): void {
    $this->get(route('cart.index'))
        ->assertSuccessful()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cart')
            ->has('items', 0)
            ->where('itemCount', 0)
            ->where('total', 0)
        );
});

test('authenticated customer cart includes quantities and totals', function (): void {
    $user = User::factory()->create();
    $cart = Cart::factory()->for($user)->create();
    $product = Product::factory()->create(['price' => 42.50, 'unit' => '١ كجم']);

    CartItem::factory()->for($cart)->for($product)->create(['quantity' => 2]);

    $this->actingAs($user)
        ->get(route('cart.index'))
        ->assertSuccessful()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cart')
            ->has('items', 1)
            ->where('items.0.quantity', 2)
            ->where('items.0.product.name', $product->name)
            ->where('subtotal', 85)
            ->where('deliveryFee', 50)
            ->where('total', 135)
        );
});

test('authenticated customer can add a product to the cart', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['in_stock' => true]);

    $this->actingAs($user)
        ->from(route('products.index'))
        ->post(route('cart.items.store'), ['product_id' => $product->id])
        ->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $user->cart->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user)
        ->from(route('products.index'))
        ->post(route('cart.items.store'), ['product_id' => $product->id]);

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $user->cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});

test('guest is redirected to login when adding a product', function (): void {
    $product = Product::factory()->create(['in_stock' => true]);

    $this->post(route('cart.items.store'), ['product_id' => $product->id])
        ->assertRedirect(route('login'));
});
