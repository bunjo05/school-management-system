<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceController extends Controller
{
    public function index($studentId, Request $request)
    {
        // Check if the user is authenticated
        $user = Auth::user();

        if (!$user) {
            // If not authenticated, return Unauthorized response
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Fetch the student based on the provided ID
        $student = Student::findOrFail($studentId);

        // Check if the logged-in user is associated with the student in the user_student pivot table
        $isAssociated = $user->students()->where('students.id', $studentId)->exists();

        // If the user is not associated with the student, return Unauthorized response
        if (!$isAssociated) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }        // Proceed with the action (the user is authorized)
        return view('performance', compact('student'));
    }
}
