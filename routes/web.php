<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\AdminMovieController;
use App\Http\Controllers\AdminFoodController;

Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/movies', [MovieController::class, 'index'])->name('Movies');

Route::get('/admin/dashboard', function () {
    return view('admin.index');
})->name('admin-dashboard');

Route::get('/admin/table', function () {
    return view('admin.table');
});

Route::get('/admin/products', function () {
    return view('admin.products');
})->name('admin-product');

Route::get('/admin/charts', function () {
    return view('admin.charts');
})->name('admin-chart');

// Route CRUD Movie dari dosen
Route::resource('/admin-movies', AdminMovieController::class);

Route::resource('/admin-foods', AdminFoodController::class);