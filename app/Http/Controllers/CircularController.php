<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class CircularController extends Controller
{
    public function index($studentId)
    {
        $student = Student::findOrFail($studentId); // Fetch the student or return 404

        return view('circular', compact('student')); // Pass $student to the view
    }
}

