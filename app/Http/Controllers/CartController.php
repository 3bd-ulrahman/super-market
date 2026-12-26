<?php

namespace App\Http\Controllers;

use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    /**
     * Display the current customer's cart.
     */
    public function index(Request $request): Response
    {
        $cartItems = collect();

        if ($request->user() instanceof User) {
            $cart = $request->user()->cart()->with('items.product.media')->first();
            $cartItems = $cart?->items ?? collect();
        }

        $items = CartItemResource::collection($cartItems)->resolve($request);
        $subtotal = $cartItems->sum(
            fn (CartItem $item): float => (float) $item->product->price * $item->quantity,
        );
        $deliveryFee = $subtotal > 0 ? 50 : 0;

        return Inertia::render('Cart', [
            'items' => $items,
            'itemCount' => (int) $cartItems->sum('quantity'),
            'subtotal' => round($subtotal, 2),
            'deliveryFee' => $deliveryFee,
            'total' => round($subtotal + $deliveryFee, 2),
        ]);
    }

    /**
     * Add an in-stock product to the authenticated customer's cart.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user() instanceof User, 401);

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::query()
            ->whereKey($validated['product_id'])
            ->where('in_stock', true)
            ->firstOrFail();
        $cart = $request->user()->cart()->firstOrCreate();
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return back();
    }

    /**
     * Update an item quantity belonging to the authenticated customer.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeCartItem($request, $cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cartItem->update($validated);

        return back();
    }

    /**
     * Remove an item from the authenticated customer's cart.
     */
    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeCartItem($request, $cartItem);
        $cartItem->delete();

        return back();
    }

    private function authorizeCartItem(Request $request, CartItem $cartItem): void
    {
        abort_unless(
            $request->user() instanceof User
                && $cartItem->cart()->where('user_id', $request->user()->id)->exists(),
            403,
        );
    }
}
