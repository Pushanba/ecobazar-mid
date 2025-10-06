<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\backend\CatagoryController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\DashboradController;
use App\Http\Controllers\backend\ProductController;

Route::get('/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');


Route::prefix('catagory/')->name('catagory.')->controller(CatagoryController::class)->group(function(){

   Route::get('/','index')->name('index');
   Route::post('/store','store')->name('store');
   route::get('/status-update/{id}','statusUpdate')->name('status');
   Route::get('/edit/{id}','edit')->name('edit');
   Route::post('/update/{id}','update')->name('update');
});



Route::prefix('products/')->name('products.')->controller(ProductController::class)->group(function(){

   Route::get('/','index')->name('index');
   Route::get('/create','create')->name('create');
   Route::post('/store','store')->name('store');
   route::get('/status-update/{id}','statusUpdate')->name('status');
   Route::get('/edit/{id}','edit')->name('edit');
   Route::post('/update/{id}','update')->name('update');



});
