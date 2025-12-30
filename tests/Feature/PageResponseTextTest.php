<?php

use App\Models\Product;
use App\Models\User;




it('should list products', function () {

    $response = $this->get('/products');

    $response

    ->assertOk()
    ->assertSeeTextInOrder(['Produto A', 'Produto B']);

});


it('should list products of the data base', function () {


    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $product1 = Product::factory()->create(['owner_id' => $user1->id]);
    $product2 = Product::factory()->create(['owner_id' => $user2->id]);

    $this->get('/products')
    ->AssertOk()
    ->assertSee(['Produto A', 'Produto B', $product1->title, $product2->title]);


});
