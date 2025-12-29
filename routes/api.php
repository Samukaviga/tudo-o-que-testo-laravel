<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/products', function () {


    $products = Product::all();

    $products = $products->map(fn($p) => ['title' => $p->title]); //cria um novo array com o 'title' => product->title

     $data = [
        ['title' => 'Produto A'],
        ['title' => 'Produto B']
    ];

    return array_merge($data, $products->toArray()); //junta os dois arrays



});