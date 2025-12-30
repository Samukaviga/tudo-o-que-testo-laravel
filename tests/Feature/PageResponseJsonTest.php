<?php

use App\Models\Product;
use App\Models\User;



test('Our products api need return a list of products', function () {


    $this->get('/api/products')
    ->assertOk()
    ->assertExactJson([
        ['title' => 'Produto A'],
        ['title' => 'Produto B']
    ]);


});

it('should list products of the data base', function () {

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $product1 = Product::factory()->create(['owner_id' => $user1->id]);
    $product2 = Product::factory()->create(['owner_id' => $user2->id]);

    $this->get('/api/products')
    ->AssertOk()
    ->assertJson([
        ['title' => 'Produto A'],
        ['title' => 'Produto B'],
        ['title' => $product1->title],
        ['title' => $product2->title]
    ]);


});
