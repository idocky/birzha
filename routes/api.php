<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;

Route::prefix('company')->group(function () {
    Route::get('/{company:edrpou}/versions', [CompanyController::class, 'versions']);
    Route::post('/', [CompanyController::class, 'store']);
});
