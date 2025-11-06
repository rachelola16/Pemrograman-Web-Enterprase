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

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'));
Route::get('/tentangkami', fn() => view('tentangkami'));
Route::get('/layanankami', fn() => view('layanankami'));
Route::get('/artikel', fn() => view('artikel'));
Route::get('/hubungikami', fn() => view('hubungikami'));


