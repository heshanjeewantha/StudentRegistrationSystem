<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_name',
        'email',
        'phone',
    ];

    /**
     * A student can be registered for many courses via registrations.
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * A student has many courses through registrations.
     */
    public function courses()
    {
        return $this->hasManyThrough(Course::class, Registration::class, 'student_id', 'id', 'id', 'course_id');
    }
}
