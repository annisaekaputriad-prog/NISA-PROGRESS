<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('menu');
});

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/admin', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function () {
    return redirect('/menu');
});

Route::get('/register', function () {
    return view('register');
});
Route::post('/register', function () {
    return redirect('/menu');
});

Route::get('/input', function () {
    return view('input');
});

Route::get('/edit', function () {
    return view('edit');
});