<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'classes_id'
    ];
    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'classes_section');
    }

    // public function circulars()
    // {
    //     return $this->hasMany(Circular::class);
    // }
}
