<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'course_code',
        'credits',
        'description'
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
