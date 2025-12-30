<?php

use App\Actions\CreateProductAction;
use App\Models\User;
use App\Notifications\NewProductionNotification;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

it('should call the action to create the product', function () {

    Notification::fake();

    //assert
    $this->mock(CreateProductAction::class)->shouldReceive('handle')->atLeast()->once();

    //arrange

    $user = User::factory()->create();

    $title = 'Product 1';

    actingAs($user);

    //act

    postJson(route('product.store', ['title' => $title, 'owner_id' => $user->id]));


});


it('should be able to create a product', function () {

    Notification::fake();

    $user = User::factory()->create();

    actingAs($user);

    (new CreateProductAction())->handle('Alguma coisa', $user);

    assertDatabaseHas('products', ['title' => 'Alguma coisa', 'owner_id' => $user->id]);

    assertDatabaseCount('products', 1);

    Notification::assertSentTo($user, NewProductionNotification::class);


});



