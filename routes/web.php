<?php

use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\OrderPdfController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("home");
});

Route::get('/contato', [ContactRequestController::class, 'create'])->name('contact.create');
Route::post('/contato', [ContactRequestController::class, 'store'])->name('contact.store');

Route::get('/dashboard/orders/{order}/pdf', OrderPdfController::class)
    ->middleware('auth')
    ->name('orders.pdf');
