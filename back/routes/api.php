<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user/logedin', function (Request $request) {
        $user = $request->user();
        return response()->json([
            'user' => $user,
            'role' => $user?->role // use nullsafe operator to prevent error
        ]);
    });
Route::post('/user/logout',[AuthController::class,'logOut']);
Route::controller(AuthController::class)->group(function(){
    Route::get('/users','index');
    Route::get('/users/{id}','show');
    Route::put('/users/update/{id}','update');
    Route::delete('/users/delete/{id}','destroy');
});
//my pharmacies
Route::controller(PharmacyController::class)->group(function(){
    Route::post('/pharmacies','store');
    Route::get('/pharmacies','index');
    Route::get('/pharmacies/single/pharmacy/{id}','show');
    Route::delete('/pharmacies/delete/pharmacy/{id}','destroy');
    Route::put('/pharmacies/update/pharmacy/{id}','update');
    Route::get('/pharmacies/created/','getPharmacy'); //getting pharmacies created by a user
});
//end pharmacies
///product categories
Route::controller(CategoryController::class)->group(function(){
    Route::post('/categories','store');
    Route::get('/categories','index');
    Route::get('/categories/{id}','show');
    Route::put('/categories/{id}/edit','update');
    Route::delete('/categories/{id}/delete','destroy');
});

//end of product categories//

///products
Route::controller(ProductController::class)->group(function(){
    Route::get('/products/get','index');
    Route::get('/products/{id}/history','getProductHistoryOnUpdate');
    Route::post('/products/create','store');
    Route::get('/products/{id}/one','show');
    Route::put('/products/{id}/edit','update');
    Route::delete('/products/{id}/delete','destroy');

});

///end of products
});


///public routes

Route::controller(AuthController::class)->group(function(){
    Route::post('/users/register','store');
    Route::post('/users','login');
});
///end of public routes
