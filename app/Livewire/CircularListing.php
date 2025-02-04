<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Circular;
use App\Models\Student;

class CircularListing extends Component
{
    public $circulars = [];
    public $studentId; // Declare as a public property

    public function mount($studentId = null) // Default null to avoid errors
    {
        $this->studentId = $studentId;

        // Find the selected student based on the ID from the URL
        if ($this->studentId) {
            $student = Student::with('classes')->find($this->studentId);

            if ($student && $student->classes->isNotEmpty()) {
                $classIds = $student->classes->pluck('id')->toArray(); // Get all class IDs

                // Fetch circulars related to the student's classes through the circular_classes pivot table
                $this->circulars = Circular::whereHas('classes', function ($query) use ($classIds) {
                    $query->whereIn('classes.id', $classIds);
                })->get();
            }
        }
    }

    public function render()
    {
        return view('livewire.circular-listing', [
            'circulars' => $this->circulars,
        ]);
    }
}
