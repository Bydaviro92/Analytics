<?php

use Illuminate\Support\Facades\Route;

it('stores unexpected request failures without recording ordinary not-found responses', function () {
    Route::get('/_tests/unexpected-failure', function (): never {
        throw new RuntimeException('Unexpected test failure');
    });

    $this->get('/_tests/unexpected-failure')->assertInternalServerError();
    $this->get('/_tests/missing-page')->assertNotFound();

    $this->assertDatabaseHas('exception_logs', [
        'exception_class' => RuntimeException::class,
        'message' => 'Unexpected test failure',
        'method' => 'GET',
        'path' => '_tests/unexpected-failure',
    ]);
    $this->assertDatabaseCount('exception_logs', 1);
});
