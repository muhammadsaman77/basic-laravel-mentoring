<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});


Route::get('/about', function(){
    return 'This is the about page';
});


Route::get('/contact', function(){
    return 'This is the contact page';
});

Route::get('/notes', [NoteController::class, 'index']);


require __DIR__.'/settings.php';
