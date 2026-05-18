<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if(!auth()->guard('web')->check()) {
        return redirect('dashboard/login');
    }
    return redirect('dashboard');
});
