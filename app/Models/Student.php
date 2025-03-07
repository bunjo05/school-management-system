<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'fName',
        'lName',
        'dob',
        'gender',
        'scholar',
        'house_id',
        'image'
    ];
    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'classes_student');
    }

    public function getSubjectsAttribute()
    {
        return $this->classes->flatMap->subjects->unique();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_student');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
    public function fees()
    {
        return $this->belongsToMany(Fee::class, 'student_fee_assignments');
    }
}
