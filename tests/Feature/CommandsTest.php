<?php

use App\Console\Commands\CreateProductCommand;
use App\Models\User;

use function Pest\Laravel\artisan;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;

it('should be able to create product via command', function () {

    $user = User::factory()->create();

    artisan(CreateProductCommand::class, ['title' => 'Product 1', 'userId' => $user->id])->assertSuccessful();

    assertDatabaseCount('products', 1);

    assertDatabaseHas('products', ['title' => 'Product 1', 'owner_id' => $user->id]);

});

it('should asks for user and title if is not passed as argument', function () {

    $user = User::factory()->create();

    artisan(CreateProductCommand::class, [])
        ->expectsQuestion('Please, provide a valid user id', $user->id)
        ->expectsQuestion('Please, provide a title for product', 'Title')
        ->expectsOutputToContain('Product created!!')
        ->assertSuccessful();

});

