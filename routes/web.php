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
Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    return "Cleared!";
});
Route::get('/','HomeController@index');
Route::get('/biography','HomeController@Biography');
Route::get('/contact-us', 'HomeController@Contact');
Route::get('/gallery', 'HomeController@Gallery');
Route::get('/in-press', 'HomeController@In_Press');
Route::post('/send-email', 'HomeController@sendemail');

Route::group(['prefix'=> 'auth', 'as'=> 'auth.'], function(){

    Route::get('/', 'LoginController@index');
    Route::post('/login', 'LoginController@loginAdmin');
    Route::get('/logout', 'LoginController@logout');

});
Route::group(['prefix'=> 'admin', 'as'=> 'admin.'], function (){
    Route::get('/dashboard', 'AdminController@dashboard');
    Route::get('/new-slider', 'AdminController@new_slider');
    Route::post('/new-slider', 'AdminController@post_new_slider');
    Route::get('/all-slider', 'AdminController@all_slider');
    Route::get('/new-journey', 'AdminController@new_Journey');
    Route::post('/new-journey', 'AdminController@post_new_Journey');
    Route::get('/all-journey', 'AdminController@all_Journey');
    Route::get('/new-media-coverage', 'AdminController@new_media_coverage');
    Route::post('/new-media-coverage', 'AdminController@post_new_media_coverage');
    Route::get('/all-media-coverage', 'AdminController@all_media_coverage');
    Route::get('/new-press', 'AdminController@new_press');
    Route::post('/new-press', 'AdminController@post_new_press');
    Route::get('/all-press', 'AdminController@all_press');
    Route::get('/new-gallery', 'AdminController@new_gallery');
    Route::post('/new-gallery', 'AdminController@post_new_gallery');
    Route::get('/all-gallery', 'AdminController@all_gallery');
    Route::get('/get-single-details', 'AdminController@get_single_details');
    Route::get('/generate-qrcode/branch/{id}','AdminController@QrCode_generate');
    Route::post('/update-status', 'AdminController@update_status');
});