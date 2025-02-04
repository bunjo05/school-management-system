<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function sections()
    {
        return $this->belongsToMany(Section::class, 'classes_section');
    }
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'classes_subject', 'classes_id', 'subject_id');
    }
    public function students()
    {
        return $this->belongsToMany(Student::class, 'classes_student');
    }

    public function feeCategories()
    {
        return $this->belongsToMany(FeeCategory::class);
    }

    public function circulars()
    {
        return $this->belongsToMany(Circular::class, 'circular_classes');
    }
}
