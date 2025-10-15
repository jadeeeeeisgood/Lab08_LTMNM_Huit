<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        // use pagination so the view can render Bootstrap pagination
        $students = Student::with('courses')->paginate(10);
        return view('students.index', compact('students'));
    }
}
