<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\CustomerController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\SslCommerzPaymentController;

Route::name('frontend.')->group(function(){

    Route::get('/',[HomeController::class,'Homepage'])->name('homepage');
    Route::get('/about',[HomeController::class,'about'])->name('about');
    Route::get('/shop/{slug?}',[HomeController::class,'shop'])->name('shop');
    Route::get('/product/{slug}',[HomeController::class,'singelProduct'])->name('product.view');
    Route::get('/search',[HomeController::class,'searchProduct'])->name('search');
    Route::get(('/add-to-cart/{productId}'),[CartController::class,'addToCart'])->name('addCart')->middleware('customer');
    Route::get('/checkout',[OrderController::class,'checkout'])->name('checkout');
    Route::post('/payment',[SslCommerzPaymentController::class,'payViaAjax'])->name('payment');
    Route::post('/success',[SslCommerzPaymentController::class,'success'])->name('success');
    Route::post('/fail',[SslCommerzPaymentController::class,'fail'])->name('fail');
});






Route::get('/sign-up',[CustomerController::class,'showRegisterForm'])->name('customer.register');

Route::post('/sign-up',[CustomerController::class,'register'])->name('customer.register.confirm');

Route::get('/sign-in',[CustomerController::class,'showLoginForm'])->name('customer.login');

Route::post('/sign-in',[CustomerController::class,'login'])->name('customer.login.confirm');

Route::get('/customer-logout',[CustomerController::class,'coustomerLogout'])->name('customer.logout');


Route::get('/google/redirect', [CustomerController::class,'googleLogin'])->name('google.login');

Route::get('/google/callback',[CustomerController::class,'googleCallback'])->name('google.callback');





Route::get('/my-pofile',[CustomerController::class,'myDashborad'] )->name('customer.profile')->middleware('customer');

Auth::routes();
