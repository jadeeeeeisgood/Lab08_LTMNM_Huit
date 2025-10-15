<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// Reports for exercise 08
Route::get('/reports/expensive-products', [ReportController::class, 'expensiveProducts'])->name('reports.expensive_products');
Route::get('/reports/category-counts', [ReportController::class, 'categoryCounts'])->name('reports.category_counts');
Route::get('/reports/students-courses', [ReportController::class, 'studentsWithCourseCount'])->name('reports.students_courses');