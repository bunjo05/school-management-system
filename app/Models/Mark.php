<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
        'scores',
        'term',
        'year',
        'section_id',
        'classes_id',
        'student_id',
        'subject_id',
        'types',
        'subType',
        'division',
        'comment'
    ];
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
