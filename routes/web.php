<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/hello-route/{id}', function ($id) {
    if ($id == "1") {
        $id = "paula";
    }
    return "hello " . $id;
});

Route::fallback(function () {
    return "505 fallback";
});//route dengan parameter nama menggunakan middleware contohMiddleware
Route::get('/hello-with-middleware/{name}', [HelloController::class, 'hello']);

// Categories (MVC + Query Builder)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::get('/', function () {
    return view('welcome');
    })->name('welcome');