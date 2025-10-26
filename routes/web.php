<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Student routes
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

// Book routes
Route::resource('books', BookController::class);

// Borrowing routes
Route::resource('borrowings', BorrowingController::class);
Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
Route::get('/borrowings-overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');
Route::get('/borrowings-borrowers', [BorrowingController::class, 'borrowers'])->name('borrowings.borrowers');