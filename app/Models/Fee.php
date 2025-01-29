<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fee extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'fee_category_id',
        'fee_subcategory_id'
    ];

    public function fee_category()
    {
        return $this->belongsTo(FeeCategory::class);
    }

    public function fee_subcategory()
    {
        return $this->belongsTo(FeeSubcategory::class);
    }

    public function assign_fees()
    {
        return $this->hasMany(AssignFee::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_fee_assignments');
    }
}
