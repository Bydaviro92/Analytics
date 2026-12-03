<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;

it('requires a customer account to view the cart', function () {
    $this->get(route('cart.index'))->assertRedirect(route('login'));
});

it('adds product quantities to the customer cart and records the funnel event', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 5]);

    $this->actingAs($user)->post(route('cart.items.store', $product), ['quantity' => 2])
        ->assertRedirect(route('cart.index'));
    $this->actingAs($user)->post(route('cart.items.store', $product), ['quantity' => 1])
        ->assertRedirect(route('cart.index'));

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $user->cart()->value('id'),
        'product_id' => $product->id,
        'quantity' => 3,
    ]);
    $this->assertDatabaseCount('analytics', 2);
    $this->assertDatabaseHas('analytics', [
        'key' => 'cart_item_added',
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);
});

it('rejects quantities above available stock', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 1]);

    $response = $this->actingAs($user)->post(route('cart.items.store', $product), ['quantity' => 2]);

    $response->assertSessionHasErrors('quantity');
    $this->assertDatabaseCount('cart_items', 0);
});

it('updates the cart quantity and tracks the change', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 6]);
    $cart = $user->cart()->create();
    $item = $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($user)->patch(route('cart.items.update', $item), [
        'quantity' => 3,
    ]);

    $response->assertRedirect(route('cart.index'));
    $this->assertDatabaseHas('cart_items', [
        'id' => $item->id,
        'quantity' => 3,
    ]);
    $this->assertDatabaseHas('analytics', [
        'key' => 'cart_item_updated',
        'product_id' => $product->id,
        'user_id' => $user->id,
    ]);
});

it('does not allow a customer to modify another customers cart item', function () {
    $owner = User::factory()->create();
    $otherCustomer = User::factory()->create();
    $product = Product::factory()->create();
    $cart = $owner->cart()->create();
    $item = $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($otherCustomer)->patch(route('cart.items.update', $item), [
        'quantity' => 4,
    ]);

    $response->assertNotFound();
    expect(CartItem::findOrFail($item->id)->quantity)->toBe(1);
});
