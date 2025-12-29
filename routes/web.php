<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products', function () {


    return view('products', ['products' => Product::all() ]);

});


Route::post('/products/store', function () {

    /*
    $product = Product::create([
        'title' => $request->title
    ]);*/

    request()->validate(['title' => ['required', 'max:255']]);


    Product::query()->create(request()->only('title'));

    return response()->json('', 201);



})->name('product.store');


Route::put('/products/{product}', function (Product $product, Request $request) {

    $product->title = $request->title;
    $product->save();

    return response()->json('', 200);


 })->name('product.update');



Route::delete('/products/{product}', function (Product $product) {

    $product->delete();

    return response()->json('Product deleted with success', 200);


 })->name('product.destroy');


 Route::delete('/products/{product}/soft-delete', function (Product $product) {

    $product->delete();

    return response()->json('Product deleted with success', 200);


 })->name('product.soft-delete');
