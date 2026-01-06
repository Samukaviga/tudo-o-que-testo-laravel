<?php

use App\Actions\CreateProductAction;
use App\Http\Middleware\TestingMiddleware;
use App\Jobs\ImportProductsJob;
use App\Mail\WelcomeEmail;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewProductionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products', function () {

    return view('products', ['products' => Product::all() ]);

});


Route::post('/products/store', function () {

    request()->validate(['title' => ['required', 'max:255']]);

   app(CreateProductAction::class)
    ->handle(request()->get('title'), auth()->user());

    return response()->json('', 201);

})->name('product.store');


Route::put('/products/{product}', function (Product $product, Request $request){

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


Route::post('/sending-email/{user}', function (User $user) {

    Mail::to($user)->send(new WelcomeEmail($user));

    return response()->json('', 200);

})->name('sending-email');


Route::post('/product/import', function () {

    $data = request()->get('data');

    dispatch(new ImportProductsJob($data, auth()->id()));

})->name('product.import');


Route::get('/secure-route', function () {

    return response()->json('', 200);

})->middleware(TestingMiddleware::class)->name('secure-route');


Route::post('/upload-avatar', function () {

    $data = request()->get('avatar');

   // dispatch(new ImportProductsJob($data, auth()->id()));

})->name('upload-avatar');
