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
    return view('user.borrow');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/pinjam', function () {
    return view('user.borrow');
});

Route::get('/pinjaman', function () {
    return view('user.loans');
});

Route::get('/preview', function () {
    return view('user.preview');
});
