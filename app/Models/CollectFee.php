<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CollectFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_category_id',
        'fee_subcategory_id',
        'student_id',
        'section_id',
        'classes_id',
        'fee_id',
        'amount'
    ];


    protected $appends = ['total_received', 'remaining_amount'];

    public function getTotalReceivedAttribute()
    {
        return self::where('student_id', $this->student_id)->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        $totalFees = AssignFee::where('student_id', $this->student_id)
            ->join('fees', 'assign_fees.fee_id', '=', 'fees.id')
            ->sum('fees.amount');

        return $totalFees - $this->total_received;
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

        public function assign_fees()
        {
            return $this->belongsTo(AssignFee::class);
        }
}
