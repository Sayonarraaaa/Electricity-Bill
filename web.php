<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\BillController;

Route::get('/', [BillController::class, 'form']);
Route::post('/bill/compute', [BillController::class, 'compute'])->name('bill.compute');

