<?php

use App\Models\Product;




it('should list products', function () { 

    $response = $this->get('/products');

    $response
    
    ->assertOk()
    ->assertSeeTextInOrder(['Produto A', 'Produto B']);

});


it('should list products of the data base', function () {

    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();
    
    $this->get('/products')
    ->AssertOk()
    ->assertSee(['Produto A', 'Produto B', $product1->title, $product2->title]);


});