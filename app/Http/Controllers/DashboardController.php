<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // $students = auth()->user()->students; // Fetch students for the logged-in user
        // $students = auth()->user()->students()->with('classes')->get();
        // $students = auth()->user()->Student::with('classes')->get();

        $students = auth()->user()->students()
        ->with(['classes.sections', 'classes.subjects', 'marks'])
        ->get();


        // $students = auth()->user()->students()->with('classes.sections', 'classes.subjects')->get();

        return view('dashboard', compact('students'));
    }
}
