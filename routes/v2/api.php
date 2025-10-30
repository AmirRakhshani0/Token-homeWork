<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/product/save' , [\App\Http\Controllers\ProductController::class , 'save']);
Route::post('/SellerUser/save' , [\App\Http\Controllers\SellerUserController::class , 'save']);
Route::get('/SellerUser/{sellerUser}' , [\App\Http\Controllers\SellerUserController::class , 'show']);


Route::middleware('auth:sanctum')->group(function (){

Route::delete('/product/{Product}/delete' , [\App\Http\Controllers\ProductController::class , 'delete']);
});

