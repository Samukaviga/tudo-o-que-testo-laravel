<?php



test('route products should has return view products', function () { 


    $this->get('/products')->assertViewIs('products');


});

it('route should list data products in the view products', function () {


    $this->get('/products')
    ->assertViewHas('products');


});