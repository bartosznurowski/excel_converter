<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExcelController;

Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
Route::post('/excel/convert', [ExcelController::class, 'convert'])->name('excel.convert');
