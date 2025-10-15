<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Student;

class ReportController extends Controller
{
    /**
     * Return products with price > 100000
     */
    public function expensiveProducts()
    {
        $products = Product::where('price', '>', 100000)->get();
        if (request()->wantsJson()) {
            return response()->json($products);
        }
        return view('reports.expensive_products', compact('products'));
    }

    /**
     * Return categories with product counts (withCount)
     */
    public function categoryCounts()
    {
        $categories = Category::withCount('products')->get();
        if (request()->wantsJson()) {
            return response()->json($categories);
        }
        return view('reports.category_counts', compact('categories'));
    }

    /**
     * Return students with number of courses registered
     */
    public function studentsWithCourseCount()
    {
        $students = Student::withCount('courses')->get();
        if (request()->wantsJson()) {
            return response()->json($students);
        }
        return view('reports.students_courses', compact('students'));
    }
}
