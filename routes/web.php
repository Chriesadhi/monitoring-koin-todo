<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoinController;
use App\Http\Controllers\TodoController; // <-- Pastikan baris ini ada

Route::get('/', [CoinController::class, 'index'])->name('monitoring.index');
Route::post('/borrow/{id}', [CoinController::class, 'borrow'])->name('borrow');
Route::post('/return/{id}', [CoinController::class, 'returnTool'])->name('return');
Route::post('/add-tool', [CoinController::class, 'addTool'])->name('addTool');
Route::post('/report-damage/{id}', [CoinController::class, 'reportDamage'])->name('reportDamage');
Route::post('/repair-tool/{id}', [CoinController::class, 'repairTool'])->name('repairTool');

Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');
Route::post('/todo/add', [TodoController::class, 'store'])->name('todo.add');
Route::post('/todo/toggle/{id}', [TodoController::class, 'toggle'])->name('todo.toggle');
Route::post('/todo/delete/{id}', [TodoController::class, 'destroy'])->name('todo.delete');