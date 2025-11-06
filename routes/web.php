<?php

use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionsController;

Route::middleware('guest')->group(function () {
    // auth
    // register
    Route::get('/register', [AuthController::class, 'register']);
    Route::post('/register', [AuthController::class, 'registerStore']);

    // login
    Route::get('/login', [AuthController::class, 'login']);
    Route::post('/login', [AuthController::class, 'loginStore'])->name('login');
});
Route::post('/logout', [AuthController::class, 'logout']);

// dashboard
Route::get('/', [DashboardController::class, 'home'])->name('home')->middleware('auth');

// profile
Route::get('/profile', [ProfileController::class, 'getprofile'])->middleware('auth');
Route::post('/profile', [ProfileController::class, 'store'])->middleware('auth');
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth');


Route::middleware('auth', 'admin')->group(function () {
    // create data
    Route::get('/category/create', [CategoriesController::class, 'create']);
    Route::post('/category', [CategoriesController::class, 'store']);

    // read data
    Route::get('/category', [CategoriesController::class, 'index']);
    Route::get('/category/{id}', [CategoriesController::class, 'show']);

    // update data
    Route::get('/category/{id}/edit', [CategoriesController::class, 'edit']);
    Route::put('/category/{id}', [CategoriesController::class, 'update']);

    // delete data
    Route::delete('/category/{id}', [CategoriesController::class, 'destroy']);
});

// CRUD Product dengan Eloquent ORM
Route::resource('/product', ProductsController::class);

Route::middleware('auth')->group(function () {
    // list transactions
    Route::get('/transactions', [TransactionsController::class, 'index']);
    Route::get('/transactions/create', [TransactionsController::class, 'create']);
    Route::post('/transactions', [TransactionsController::class, 'store']);

    // admin
    Route::put('/transactions/{id}', [TransactionsController::class, 'update']);
});
