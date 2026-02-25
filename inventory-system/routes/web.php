<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\ExpenseController;

// --------------------------
// Product Routes
// --------------------------

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('product')->controller(ProductController::class)->group(function () {
    Route::get('/index', 'index')->name('product.index');
    Route::get('/create', 'create')->name('product.create');
    Route::post('/store', 'store')->name('product.store');
});

// --------------------------
// Sale Routes
// --------------------------
Route::prefix('sale')->controller(SaleController::class)->group(function () {
    Route::get('/create', 'create')->name('sale.create');
    Route::post('/store', 'store')->name('sale.store');
});

// --------------------------
// Expense Routes
// --------------------------
Route::prefix('expense')->controller(ExpenseController::class)->group(function () {
    Route::get('/create', 'create')->name('expense.create');
    Route::post('/store', 'store')->name('expense.store');
});

// --------------------------
// Report Routes
// --------------------------
Route::prefix('report')->controller(FinancialReportController::class)->group(function () {
    Route::get('/financial', 'index')->name('financial.report');
});