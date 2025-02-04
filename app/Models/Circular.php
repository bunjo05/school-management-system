<?php

namespace App\Models;

use App\Models\Classes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Circular extends Model
{
    use HasFactory;

    protected $fillable = [
        'classes_id',
        'title',
        'description',
    ];

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'circular_classes');
    }
}
