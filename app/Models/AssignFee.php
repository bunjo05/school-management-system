<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_category_id',
        'fee_subcategory_id',
        'student_id',
        'section_id',
        'classes_id',
        'fee_id',
    ];


public function getRemainingAmountAttribute()
{
    $totalFeesQuery = AssignFee::where('student_id', $this->student_id)
        ->join('fees', 'assign_fees.fee_id', '=', 'fees.id');

    // Debug
    if (!$totalFeesQuery->exists()) {
        return 0; // Or some default value
    }

    $totalFees = $totalFeesQuery->sum('fees.amount');

    return $totalFees - ($this->total_received ?? 0);
}

        // In AssignFee model
        public function fee_category()
        {
            return $this->belongsTo(FeeCategory::class);
        }

        public function fee_subcategory()
        {
            return $this->belongsTo(FeeSubcategory::class);
        }

        public function student()
        {
            return $this->belongsTo(Student::class);
        }

        public function fee()
        {
            return $this->belongsTo(Fee::class);
        }
}
