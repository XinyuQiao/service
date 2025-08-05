<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::statamic('/', 'home', [
    'load' => '/home'
]);

Route::statamic('/{slug}', 'page', [
    'load' => '/pages/{slug}'
]);

Route::statamic('cp');