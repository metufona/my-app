<?php

use App\Http\Controllers\ProfileController;
use App\Models\Card;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.main');
Route::view('/login-fake', 'pages.login');
Route::view('/profile-fake', 'pages.profile', ['name'=>'Kate','email'=>'metufona@gmail.com']);
Route::view('/rules', 'pages.rules', ['rules'=>['Be nice', 'Be polite', 'Be a kitty']]);




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/cards', function(){
    return Card::all();
});

Route::get('/characters', function(){
    return \App\Models\Character::find(3);
});

require __DIR__.'/auth.php';
