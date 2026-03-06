<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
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


Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/Produit', [ProductController::class, 'shop'])
    ->name('products.shop');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::get('/mypage', [OrderController::class,'index'])
    ->name('mypage')
    ->middleware('auth');

// web.php
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('/admin/products/create', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('/admin/products/store', [ProductController::class, 'store'])
    ->name('products.store');

Route::get('/produit/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::post('/produit/{id}/react', 
    [ProductController::class, 'toggleReaction'])
    ->middleware('auth')
    ->name('products.react');

/*
|--------------------------------------------------------------------------
| AUTH GOOGLE
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');



    // Afficher panier


// Ajouter produit au panier
Route::post('/cart/ajouter', [CartController::class, 'add'])->name('cart.add');

// Supprimer produit du panier
Route::post('/cart/supprimer', [CartController::class, 'remove'])->name('cart.remove');

// Mettre à jour la quantité
Route::post('/panier/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');


Route::get('/checkout',[CheckoutController::class,'index'])->name('checkout');
Route::post('/checkout/store',[CheckoutController::class,'store'])->name('checkout.store');

Route::get('/payment/{order}',[PaymentController::class,'index'])->name('payment');
Route::post('/stripe/{order}',[PaymentController::class,'stripe'])->name('stripe');

Route::get('/success',[PaymentController::class,'success'])->name('success');

