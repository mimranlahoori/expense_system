<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeCategoryController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryPaymentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');




    // Categories Routes
    Route::resource('income_categories', IncomeCategoryController::class);
    Route::resource('expense_categories', ExpenseCategoryController::class);

    // Transaction Routes
    Route::resource('incomes', IncomeController::class);
    Route::resource('expenses', ExpenseController::class);

    Route::resource('classrooms', ClassroomController::class);
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);

    // 💼 Salary Payments
    Route::resource('salaries', SalaryPaymentController::class);

    // 🎓 Student Fees
    Route::resource('fees', StudentFeeController::class);



});

require __DIR__ . '/auth.php';
