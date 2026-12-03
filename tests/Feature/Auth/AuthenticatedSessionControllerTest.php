<?php

use App\Models\User;

it('authenticates a customer with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'customer@example.com',
        'password' => 'CorrectPassword123!',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'CorrectPassword123!',
    ]);

    $response->assertRedirect(route('catalog.index'));
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid login credentials', function () {
    $user = User::factory()->create([
        'email' => 'customer@example.com',
        'password' => 'CorrectPassword123!',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'WrongPassword123!',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('logs the customer out and ends the session', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('catalog.index'));
    $this->assertGuest();
});
