<?php

use App\Http\Controllers\ClothesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/',[ClothesController::class , 'index'])->name('index');