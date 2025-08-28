<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('brands', BrandController::class)->only(['index', 'store', 'update', 'destroy']);

Route::resource('categories', CategoryController::class)->parameters(['categories' => 'category']);
Route::get('categories/modal/create', [CategoryController::class,'modalCreate'])->name('categories.modal.create');
Route::get('categories/modal/{category}/edit', [CategoryController::class,'modalEdit'])->name('categories.modal.edit');

Route::resource('brands', BrandController::class)->parameters(['brands'=>'brand']);
Route::get('brands/modal/create', [BrandController::class,'modalCreate'])->name('brands.modal.create');
Route::get('brands/modal/{brand}/edit', [BrandController::class,'modalEdit'])->name('brands.modal.edit');

