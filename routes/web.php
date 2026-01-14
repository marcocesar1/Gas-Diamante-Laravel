<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');



Route::get('utilities', [App\Http\Controllers\UtilitiesController::class, 'index'])->name('utilities');
Route::resource('incomes', App\Http\Controllers\IncomeController::class)->names('incomes');
Route::resource('expenses', App\Http\Controllers\ExpenseController::class)->names('expenses');
Route::resource('providers', App\Http\Controllers\ProviderController::class)->names('provider');
Route::get('providers/detail/{id}', [App\Http\Controllers\ProviderController::class, 'detail'])->name('provider-detail');
