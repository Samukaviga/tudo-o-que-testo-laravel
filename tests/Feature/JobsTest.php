<?php

use App\Jobs\ImportProductsJob;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;

it('should dispatch a job to the queue', function () {

    Queue::fake();

    $user = User::factory()->create();

    actingAs($user);

    $this->post(route('product.import'), [

        'data' => [
            ['title' => 'Product 1'],
            ['title' => 'Product 2'],
            ['title' => 'Product 3'],
        ]
    ])->assertOk();

    Queue::assertPushed(ImportProductsJob::class);

});

it('should import products', function () {

    $user = User::factory()->create();

    $data = [
        ['title' => 'Product 1'],
        ['title' => 'Product 2'],
        ['title' => 'Product 3'],
    ];

    (new ImportProductsJob($data, $user->id))->handle();

    assertDatabaseHas('products', ['title' => 'Product 1']);
    assertDatabaseHas('products', ['title' => 'Product 2']);
    assertDatabaseHas('products', ['title' => 'Product 3']);

    assertDatabaseCount('products', 3);


});
