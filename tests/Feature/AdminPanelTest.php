<?php

use App\Models\Analytic;
use App\Models\ExceptionLog;
use App\Models\User;

it('allows administrators to view the analytics panel', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    Analytic::factory()->create(['key' => 'product_viewed']);

    $response = $this->actingAs($admin)->get('/admin/analytics');

    $response->assertOk()->assertSee('Analíticas');
});

it('denies panel access to a regular customer', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get('/admin/analytics')->assertForbidden();
});

it('renders product and category management forms for administrators', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin);

    $this->get('/admin/products/create')->assertOk();
    $this->get('/admin/categories/create')->assertOk();
});

it('renders the order and error log resources for administrators', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin);

    $this->get('/admin/orders')->assertOk();
    $this->get('/admin/exception-logs')->assertOk();

    $exception = ExceptionLog::factory()->create();
    $this->get('/admin/exception-logs/'.$exception->id)->assertOk();
});
