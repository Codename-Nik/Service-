<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');;

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::post('/contacts/submit', 'App\Http\Controllers\contactController@submit')->name("contact-form");

Route::get('/contacts/userMessages', 'App\Http\Controllers\contactController@showUserMessages')->name("contact-usermessages");

Route::get('/contacts/userMessages/{id}', 'App\Http\Controllers\contactController@showOneMessage')->name("contact-onemessage");

Route::get('/contacts/userMessages/{id}/updateForm', 'App\Http\Controllers\contactController@showUpdateForm')->name("contact-updateform");

Route::post('/contacts/userMessages/{id}/updateSave', 'App\Http\Controllers\contactController@update')->name("contact-update");

Route::get('/contacts/userMessages/{id}/delete', 'App\Http\Controllers\contactController@delete')->name("contact-delete");