<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'description', 'max_seats'];

    public function enrollments()
    {
        return $this->hasMany(\App\Models\CourseEnroll::class);
    }

    // Agar pivot ke through directly students chahiye:
    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student')
            ->withPivot('registered_at')
            ->withTimestamps();
    }
}
