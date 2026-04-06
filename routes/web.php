<?php
use App\Http\Controllers\FirstController;
use Illuminate\Support\Facades\Route;


Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/service', [FirstController::class, 'Service'])->name('service');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/',[FirstController::class,'index'])->name('index');

