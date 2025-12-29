<?php

use App\Models\Product;



test('Our products api need return a list of products', function () { 


    $this->get('/api/products')
    ->assertOk()
    ->assertExactJson([
        ['title' => 'Produto A'],
        ['title' => 'Produto B']
    ]);


});

it('should list products of the data base', function () {

    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();
    
    $this->get('/api/products')
    ->AssertOk()
    ->assertJson([
        ['title' => 'Produto A'], 
        ['title' => 'Produto B'], 
        ['title' => $product1->title], 
        ['title' => $product2->title]
    ]);


});
