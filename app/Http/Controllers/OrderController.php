<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Resources\CartItemResource;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $cart = $this->loadCart($user);

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $summary = $this->summarizeCart($cart);

        return Inertia::render('Checkout', [
            'items' => CartItemResource::collection($cart->items)->resolve($request),
            ...$summary,
        ]);
    }

    /**
     * Create an order from the customer's cart and clear the cart.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($user, $validated): Order {
            $cart = $this->loadCart($user, true);

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'السلة فارغة.',
                ]);
            }

            $subtotal = $cart->items->sum(
                fn (CartItem $item): float => (float) $item->product->price * $item->quantity,
            );
            $deliveryFee = 50.00;
            $order = $user->orders()->create([
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'delivery_address' => $validated['address'].($validated['notes'] ? '، '.$validated['notes'] : ''),
                'status' => OrderStatus::Pending,
            ]);

            foreach ($cart->items as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'price_at_purchase' => $cartItem->product->price,
                    'quantity' => $cartItem->quantity,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order);
    }

    /**
     * Display the order confirmation page.
     */
    public function show(Request $request, Order $order): Response
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return Inertia::render('OrderSuccess', [
            'order' => OrderResource::make($order)->resolve($request),
        ]);
    }

    private function loadCart(User $user, bool $lock = false): ?Cart
    {
        $query = $user->cart()->with('items.product');

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * @return array{subtotal: float, deliveryFee: float, total: float, itemCount: int}
     */
    private function summarizeCart(Cart $cart): array
    {
        $subtotal = $cart->items->sum(
            fn (CartItem $item): float => (float) $item->product->price * $item->quantity,
        );
        $deliveryFee = 50.00;

        return [
            'subtotal' => round($subtotal, 2),
            'deliveryFee' => $deliveryFee,
            'total' => round($subtotal + $deliveryFee, 2),
            'itemCount' => (int) $cart->items->sum('quantity'),
        ];
    }
}
