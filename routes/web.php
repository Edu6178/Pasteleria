<?php

use Illuminate\Support\Facades\Route;

// Ruta del inicio (Landing Page)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Ruta para ver el formulario de Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Ruta para ver el formulario de Registro
Route::get('/register', function () {
    return view('auth.register');
})->name('register');