<?php

use App\Models\Order;
use App\Models\User;

it('does not expose another customers order', function () {
    $owner = User::factory()->create();
    $otherCustomer = User::factory()->create();
    $order = Order::factory()->for($owner)->create();

    $this->actingAs($otherCustomer)
        ->get(route('orders.show', $order))
        ->assertNotFound();
});
