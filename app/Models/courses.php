<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class courses extends Model
{
     use HasFactory;

    protected $fillable = ['course_name', 'description'];
    public function studeent()
    {
        return $this->belongsTo(studeents::class);
    }
    public function enrollments()
    {
        return $this->hasMany(enrollments::class);
    }
    //
}
