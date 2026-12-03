<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\AnalyticsRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request, AnalyticsRecorder $analytics): View
    {
        $cart = $request->user()->cart()->with('items.product')->first();

        if ($cart) {
            $analytics->record('cart_viewed', properties: [
                'items_count' => $cart->items->sum('quantity'),
            ]);
        }

        $subtotalCents = $cart?->items->sum(
            fn (CartItem $item): int => $item->product->price_cents * $item->quantity,
        ) ?? 0;

        return view('cart.index', compact('cart', 'subtotalCents'));
    }

    public function store(Request $request, Product $product, AnalyticsRecorder $analytics): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($product->is_active, 404);

        $cartItem = DB::transaction(function () use ($request, $product, $validated): CartItem {
            $user = User::query()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $cart = $user->cart()->firstOrCreate();
            $cart = Cart::query()->whereKey($cart->id)->lockForUpdate()->firstOrFail();
            $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();
            $existingItem = $cart->items()->whereBelongsTo($lockedProduct)->first();
            $quantity = ($existingItem?->quantity ?? 0) + $validated['quantity'];

            if (! $lockedProduct->is_active || $quantity > $lockedProduct->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'No hay suficiente stock para esa cantidad.',
                ]);
            }

            return $cart->items()->updateOrCreate(
                ['product_id' => $lockedProduct->id],
                ['quantity' => $quantity],
            );
        });

        $analytics->record('cart_item_added', $product, properties: [
            'quantity' => $cartItem->quantity,
        ]);

        return redirect()->route('cart.index')->with('status', 'Producto añadido al carrito.');
    }

    public function update(
        Request $request,
        CartItem $cartItem,
        AnalyticsRecorder $analytics,
    ): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $updatedItem = DB::transaction(function () use ($request, $cartItem, $validated): CartItem {
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();
            $ownedItem = $cart->items()->findOrFail($cartItem->id);
            $product = Product::query()->whereKey($ownedItem->product_id)->lockForUpdate()->firstOrFail();

            if ($validated['quantity'] > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'No hay suficiente stock para esa cantidad.',
                ]);
            }

            $ownedItem->update(['quantity' => $validated['quantity']]);

            return $ownedItem->load('product');
        });

        $analytics->record('cart_item_updated', $updatedItem->product, properties: [
            'quantity' => $updatedItem->quantity,
        ]);

        return redirect()->route('cart.index')->with('status', 'Carrito actualizado.');
    }

    public function destroy(Request $request, CartItem $cartItem, AnalyticsRecorder $analytics): RedirectResponse
    {
        $product = DB::transaction(function () use ($request, $cartItem): Product {
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();
            $ownedItem = $cart->items()->with('product')->findOrFail($cartItem->id);
            $product = $ownedItem->product;
            $ownedItem->delete();

            return $product;
        });

        $analytics->record('cart_item_removed', $product);

        return redirect()->route('cart.index')->with('status', 'Producto eliminado del carrito.');
    }
}
