<?php

namespace App\Livewire;

use App\Models\Student;
use Livewire\Component;

class Performance extends Component
{
    public $studentId;
    public $student;

    public function mount($studentId)
    {
        $this->studentId = $studentId;
        $this->student = Student::with(['classes.sections', 'classes.subjects', 'marks'])->findOrFail($this->studentId);
    }

    public function render()
    {
        return view('livewire.performance', [
            'student' => $this->student
        ]);
    }
}
