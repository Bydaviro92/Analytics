<?php

use App\Models\User;

it('creates an account and signs the customer in', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Ana García',
        'email' => 'ana@example.com',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ]);

    $response->assertRedirect(route('catalog.index'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'name' => 'Ana García',
        'email' => 'ana@example.com',
        'is_admin' => false,
    ]);
    expect(User::query()->where('email', 'ana@example.com')->first()->password)
        ->not->toBe('StrongPassword123!');
});

it('rejects a registration with a mismatched password confirmation', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Ana García',
        'email' => 'ana@example.com',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'DifferentPassword123!',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertDatabaseCount('users', 0);
    $this->assertGuest();
});
