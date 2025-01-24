<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'scores',
        'student_id',
        'section_id',
        'classes_id',
        // 'subject_id',
        'status',
        'date'
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function subject()
    {
        return $this->hasMany(Subject::class);
    }

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'classes_student');
    }

    public function section()
    {
        return $this->belongsToMany(Section::class, 'classes_section');
    }
}
