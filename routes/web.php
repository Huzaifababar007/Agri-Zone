<?php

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
Artisan::call('storage:link');

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::any('user/add_product', 'ListingController@index')->name('listing.index')->middleware('auth');
Route::post('add_product_db', 'ListingController@addProduct')->name('addProd')->middleware('auth');
Route::any('user/listings', 'ListingController@viewListings')->name('user_listing')->middleware('auth');

Route::any('rent/view_products', 'ListingController@viewRental')->name('view_rentals');
Route::any('buy/view_products', 'ListingController@buyProducts')->name('view_sale');
Route::any('aboutus', 'ListingController@faqFun')->name('faqpage');
Route::any('contact', 'ListingController@contactFun')->name('contactpage');
Route::any('learn', 'ListingController@learnFun')->name('learnpage');

Route::any('listing/view_products/{id}', 'ListingController@singleProduct')->name('single_product');