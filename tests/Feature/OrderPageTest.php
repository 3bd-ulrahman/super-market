<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('authenticated customer can view checkout with cart summary', function (): void {
    $user = User::factory()->create();
    $cart = Cart::factory()->for($user)->create();
    $product = Product::factory()->create(['price' => 40]);
    CartItem::factory()->for($cart)->for($product)->create(['quantity' => 2]);

    $this->actingAs($user)
        ->get(route('checkout.create'))
        ->assertSuccessful()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Checkout')
            ->has('items', 1)
            ->where('subtotal', 80)
            ->where('total', 130)
        );
});

test('customer confirmation stores the order, clears the cart, and redirects to success', function (): void {
    $user = User::factory()->create();
    $cart = Cart::factory()->for($user)->create();
    $product = Product::factory()->create(['price' => 40]);
    CartItem::factory()->for($cart)->for($product)->create(['quantity' => 2]);

    $response = $this->actingAs($user)
        ->from(route('checkout.create'))
        ->post(route('orders.store'), [
            'address' => 'شارع الاختبار ١',
            'notes' => 'اتصل قبل الوصول',
        ]);

    $order = Order::query()->where('user_id', $user->id)->sole();

    $response->assertRedirect(route('orders.show', $order));
    expect($order->subtotal)->toBe('80.00')
        ->and($order->delivery_fee)->toBe('50.00')
        ->and($order->total)->toBe('130.00');

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'price_at_purchase' => 40,
        'quantity' => 2,
    ]);
    $this->assertDatabaseMissing('cart_items', ['cart_id' => $cart->id]);
});

test('order success page belongs to the authenticated customer', function (): void {
    $order = Order::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('orders.show', $order))
        ->assertNotFound();
});
