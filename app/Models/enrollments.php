<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class enrollments extends Model
{
    use HasFactory;

    protected $fillable = ['enrollment_date', 'student_id', 'course_id'];
    public function studeent()
    {
        return $this->belongsTo(studeents::class);
    }
    public function courses()
    {
        return $this->hasMany(courses::class);
    }
    //
}
