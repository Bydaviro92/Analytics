<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalyticsRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request, AnalyticsRecorder $analytics): View|RedirectResponse
    {
        $cart = $request->user()->cart()->with('items.product')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Añade algún producto antes de continuar.');
        }

        $subtotalCents = $cart->items->sum(
            fn (CartItem $item): int => $item->product->price_cents * $item->quantity,
        );

        $analytics->record('checkout_started', properties: [
            'items_count' => $cart->items->sum('quantity'),
            'total_cents' => $subtotalCents,
        ]);

        return view('checkout.create', compact('cart', 'subtotalCents'));
    }

    public function store(Request $request, AnalyticsRecorder $analytics): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
        ]);

        $order = DB::transaction(function () use ($request, $validated): Order {
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'El carrito está vacío.',
                ]);
            }

            $cartItems = $cart->items()->orderBy('id')->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'El carrito está vacío.',
                ]);
            }

            $products = Product::query()
                ->whereKey($cartItems->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalCents = 0;

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if (! $product || ! $product->is_active || $cartItem->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Uno de los productos ya no tiene stock suficiente.',
                    ]);
                }

                $totalCents += $product->price_cents * $cartItem->quantity;
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'total_cents' => $totalCents,
                ...$validated,
            ]);

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price_cents' => $product->price_cents,
                    'quantity' => $cartItem->quantity,
                ]);

                $product->decrement('stock', $cartItem->quantity);
            }

            $cart->items()->delete();

            return $order->load('items.product');
        });

        foreach ($order->items as $item) {
            $analytics->record('order_placed', $item->product, $order, [
                'quantity' => $item->quantity,
                'unit_price_cents' => $item->unit_price_cents,
            ]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Pedido realizado correctamente.');
    }
}
