<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseEnroll extends Model
{
    public $table = 'course_enroll';
    protected $fillable= ['student_id', 'course_id'];

    public function student(){
        return $this->belongsTo(Student::class);
    }
    public function course(){
        return $this->belongsTo(Course::class);
    }
}
