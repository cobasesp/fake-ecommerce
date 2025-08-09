<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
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

Route::get('/products', [ProductController::class, 'index'])->middleware('api.cache');
Route::get('/products/{id}', [ProductController::class, 'getProductById'])->middleware('api.cache');
Route::get('/search/{name}', [ProductController::class, 'searchProducts'])->middleware('api.cache');
Route::post('/products', [ProductController::class, 'createNewProduct']);
Route::put('/products/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);

Route::get('/cart/{uuid}', [CartController::class, 'getCart']);
Route::post('/cart/{uuid?}', [CartController::class, 'createOrUpdateCart']);
Route::delete('/cart/{uuid}', [CartController::class, 'deleteCart']);

Route::post('/order', [OrderController::class, 'createNewOrder']);
