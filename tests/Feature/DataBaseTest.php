<?php

use App\Models\Product;

use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertSoftDeleted;
use function PHPUnit\Framework\assertSame;

it('should be able a create the product', function () {


    $user = User::factory()->create();

    actingAs($user);

    $this->post(route('product.store'), ['title' => 'Titulo qualquer'])
        ->assertCreated();

    assertDatabaseHas('products', ['title' => 'Titulo qualquer']);
    assertDatabaseCount('products', 1);

});

it('should be able a update the product', function () {

    $user = User::factory()->create();

    $product = Product::factory()->create(['title' => 'titulo primeiro', 'owner_id' => $user->id]);

    $this->put(route('product.update', $product), ['title' => 'titulo novo'])->assertOk();

    assertDatabaseHas('products', ['id' => $product->id, 'title' => 'titulo novo']);

    //  assertSame('titulo novo', $product->title);

});

it('should be able a delete the product', function () {


    $user = User::factory()->create();

    $product = Product::factory()->create(['owner_id' => $user->id]);

    $this->delete(route('product.destroy', $product))->assertOk();

    assertDatabaseEmpty('products');

    assertDatabaseMissing('products', ['id' => $product->id]);

    assertDatabaseCount('products', 0);

})->todo();

it('should be able to soft delete the product', function () {

    $user = User::factory()->create();

    $product = Product::factory()->create(['owner_id' => $user->id]);

    $this->delete(route('product.soft-delete', $product))->assertOk();

    assertSoftDeleted('products', ['id' => $product->id]);


});
