<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;

Route::get('/', [CardController::class, 'index'])->name('card.index');


Route::get('/hello', function () {
    return "Hello, Pasatorn!!";
});

Route::get('/card', [CardController::class, 'show'])->name('card.show');