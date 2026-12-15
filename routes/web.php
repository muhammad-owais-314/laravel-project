<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome' , ["name"=>"owais"]);
});

Route::get('/about', function (){
    return view('about');
});

Route::get('/home', function () {
    return view('home');
});
Route::get('/viewProducts', [ProductController::class,'viewProducts']);
