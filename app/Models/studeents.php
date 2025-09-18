<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class studeents extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'course_id'];
    public function studeentHasOne()
    {
        return $this->belongsTo(studeents::class);
    }
    public function courses()
    {
        return $this->hasMany(courses::class);
    }
    //
    //
}
