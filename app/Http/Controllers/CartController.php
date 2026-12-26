<?php

namespace App\Http\Controllers;

use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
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

        $cart = auth()->user()->cart()->with('items.product.media')->first();
        $cartItems = $cart?->items ?? collect();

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
