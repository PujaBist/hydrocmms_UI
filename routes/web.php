<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkOrderSearchController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/api/search/work-orders', [WorkOrderSearchController::class, 'search'])->name('search.work-orders');
});
