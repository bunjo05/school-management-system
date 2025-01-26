<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FeeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];
    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_fee_assignments');
    }
}
