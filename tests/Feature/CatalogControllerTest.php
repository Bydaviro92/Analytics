<?php

use App\Models\Category;
use App\Models\Analytic;
use App\Models\Product;
use App\Models\User;

it('filters products by search category price and order', function () {
    $category = Category::factory()->create(['name' => 'Equipamiento', 'slug' => 'equipamiento']);
    $matchingProduct = Product::factory()->for($category)->create([
        'name' => 'Mancuernas ajustables',
        'slug' => 'mancuernas-ajustables',
        'price_cents' => 2500,
    ]);
    Product::factory()->for($category)->create([
        'name' => 'Banco de pesas',
        'slug' => 'banco-pesas',
        'price_cents' => 6500,
    ]);
    Product::factory()->create([
        'name' => 'Camiseta',
        'slug' => 'camiseta',
        'price_cents' => 2000,
    ]);

    $response = $this->get(route('catalog.index', [
        'q' => 'mancuernas',
        'category' => $category->slug,
        'min_price' => '20',
        'max_price' => '30',
        'sort' => 'price_asc',
    ]));

    $response->assertOk()->assertSee($matchingProduct->name)->assertDontSee('Banco de pesas');
    $this->assertDatabaseHas('analytics', [
        'key' => 'catalog_viewed',
        'product_id' => null,
    ]);
});

it('records product views and renders descriptions as escaped text', function () {
    $product = Product::factory()->create([
        'description' => '<script>alert("unsafe")</script>',
    ]);

    $response = $this->get(route('products.show', $product));

    $response->assertOk();
    expect($response->getContent())
        ->toContain('&lt;script&gt;')
        ->not->toContain('<script>alert("unsafe")</script>');
    $this->assertDatabaseHas('analytics', [
        'key' => 'product_viewed',
        'product_id' => $product->id,
    ]);
});

it('hides inactive products from their detail pages', function () {
    $product = Product::factory()->create(['is_active' => false]);

    $this->get(route('products.show', $product))->assertNotFound();
});

it('keeps an anonymous visitor identifier when the customer signs in', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create();

    $this->get(route('products.show', $product))->assertOk();
    $anonymousVisitorId = Analytic::query()->where('key', 'product_viewed')->value('visitor_id');

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('catalog.index'));
    $this->get(route('catalog.index'))->assertOk();

    $catalogEvent = Analytic::query()->where('key', 'catalog_viewed')->latest('id')->firstOrFail();
    expect($anonymousVisitorId)->not->toBeNull();
    expect($catalogEvent->visitor_id)->toBe($anonymousVisitorId);
});
