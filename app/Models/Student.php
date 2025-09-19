<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
class Student extends Model
{   
    use HasFactory, HasRoles;
    protected $fillable = ['user_id', 'roll_number'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_student')
            ->withPivot('registered_at')
            ->withTimestamps();
    }
}
