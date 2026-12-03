<?php

use App\Models\User;
use App\Models\Analytic;
use App\Models\Product;

it('updates the signed-in customer profile', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('profile.update'), [
        'name' => 'Nuevo Nombre',
        'email' => 'nuevo@example.com',
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Nuevo Nombre',
        'email' => 'nuevo@example.com',
    ]);
});

it('requires the current password before changing the password', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
        'current_password' => 'not-the-current-password',
    ]);

    $response->assertSessionHasErrors('current_password');
    expect($user->fresh()->password)->not->toBe('NewPassword123!');
});

it('deletes the account after confirming its password', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cart = $user->cart()->create();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
    ]);
    $order = $user->orders()->create([
        'status' => 'pending',
        'total_cents' => $product->price_cents,
        'shipping_name' => $user->name,
        'shipping_address' => 'Calle Mayor 10',
        'shipping_city' => 'Madrid',
        'shipping_postal_code' => '28001',
    ]);
    $analytic = Analytic::factory()->for($user)->create([
        'product_id' => $product->id,
    ]);

    $response = $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'password',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('catalog.index'));
    $response->assertSessionHas('status', 'Tu cuenta se ha eliminado.');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => null]);
    $this->assertDatabaseHas('analytics', ['id' => $analytic->id, 'user_id' => null]);
});

it('keeps the account when deletion password confirmation is incorrect', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'incorrect-password',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseHas('users', ['id' => $user->id]);
});
