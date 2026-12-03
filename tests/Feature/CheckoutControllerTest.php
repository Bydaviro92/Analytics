<?php

use App\Models\Product;
use App\Models\User;

it('creates an order, reduces stock, clears the cart and completes analytics', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create([
        'name' => 'Mancuernas',
        'price_cents' => 2599,
        'stock' => 5,
    ]);
    $cart = $user->cart()->create();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'shipping_name' => 'Ana García',
        'shipping_address' => 'Calle Mayor 10',
        'shipping_city' => 'Madrid',
        'shipping_postal_code' => '28001',
    ]);

    $order = $user->orders()->firstOrFail();
    $response->assertRedirect(route('orders.show', $order));
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'total_cents' => 5198,
        'status' => 'pending',
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => 'Mancuernas',
        'quantity' => 2,
        'unit_price_cents' => 2599,
    ]);
    expect($product->fresh()->stock)->toBe(3);
    $this->assertDatabaseCount('cart_items', 0);
    $this->assertDatabaseHas('analytics', [
        'key' => 'order_placed',
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
    ]);
});

it('keeps the cart and stock unchanged if the product is no longer available', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 1]);
    $cart = $user->cart()->create();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'shipping_name' => 'Ana García',
        'shipping_address' => 'Calle Mayor 10',
        'shipping_city' => 'Madrid',
        'shipping_postal_code' => '28001',
    ]);

    $response->assertSessionHasErrors('cart');
    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseCount('cart_items', 1);
    expect($product->fresh()->stock)->toBe(1);
});
