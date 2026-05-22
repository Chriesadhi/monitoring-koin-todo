<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoinController;
use App\Http\Controllers\TodoController;

// --- GERBANG KEAMANAN (LOGIN & LOGOUT) ---
Route::get('/login', [CoinController::class, 'loginForm'])->name('login');
Route::post('/login', [CoinController::class, 'login']);
Route::get('/logout', [CoinController::class, 'logout'])->name('logout');

// --- SISTEM UTAMA (BENGKEL) ---
Route::get('/', [CoinController::class, 'index'])->name('monitoring.index');
Route::post('/borrow/{id}', [CoinController::class, 'borrow'])->name('borrow');
Route::post('/return/{id}', [CoinController::class, 'returnTool'])->name('return');
Route::post('/add-tool', [CoinController::class, 'addTool'])->name('addTool');
Route::post('/add-student', [CoinController::class, 'addStudent'])->name('addStudent'); // <-- RUTE BARU MAHASISWA
Route::post('/report-damage/{id}', [CoinController::class, 'reportDamage'])->name('reportDamage');
Route::post('/repair-tool/{id}', [CoinController::class, 'repairTool'])->name('repairTool');

// --- LOG TUGAS (TODO) ---
Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');
Route::post('/todo/add', [TodoController::class, 'store'])->name('todo.add');
Route::post('/todo/toggle/{id}', [TodoController::class, 'toggle'])->name('todo.toggle');
Route::post('/todo/delete/{id}', [TodoController::class, 'destroy'])->name('todo.delete');