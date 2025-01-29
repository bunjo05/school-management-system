<?php

namespace App\Livewire;

use App\Models\Student;
use Livewire\Component;
use App\Models\AssignFee;
use App\Models\CollectFee;

class StudentCollectFees extends Component
{
    public $studentId;
    public $student;
    public $collectFees;
    public $assignedFees;

    public function mount($studentId)
    {
        $this->studentId = $studentId;
        $this->student = Student::findOrFail($studentId);

        // Ensure collections are never null, even if no records exist
        $this->collectFees = CollectFee::where('student_id', $studentId)->get() ?? collect();
        $this->assignedFees = AssignFee::where('student_id', $studentId)->get() ?? collect();
    }

    public function render()
    {
        return view('livewire.student-collect-fees', [
            'collectFees' => $this->collectFees,
            'assignedFees' => $this->assignedFees
        ]);
    }
}
