<?php

use App\Http\Middleware\TestingMiddleware;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('should block a request if the user does not have the following email: testing@gmail.com', function () {


    $user = User::factory()->create(['email' => 'email@qualquer.com']);

    $userCorrect = User::factory()->create(['email' => 'testing@gmail.com']);

    actingAs($user);

    $this->get(route('secure-route'))->assertForbidden(); //403 Nao autorizado

    actingAs($userCorrect);

    get(route('secure-route'))->assertOk();


});


it('check if is being called', function () {

    $this->mock(TestingMiddleware::class)
        ->shouldReceive('handle')
        ->atLeast()->once();

    get(route('secure-route'));


});

