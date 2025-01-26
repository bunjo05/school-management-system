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
}
