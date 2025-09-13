<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnroll;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NonAdminController extends Controller
{
    /**
     * Show student dashboard with available courses
     */
    public function studentDashboard()
    {
        // Current logged-in student
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        // Fetch courses with enrollment count
        $courses = Course::withCount('enrollments')->get();

        // Already enrolled courses by this student
        $enrolledCourseIds = CourseEnroll::where('student_id', $student->id)
                                ->pluck('course_id')
                                ->toArray();

        return view('non-admin.student.index', compact('courses', 'enrolledCourseIds'));
    }

    /**
     * Enroll logged-in student in a course
     */
    public function enroll($courseId)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        $course = Course::findOrFail($courseId);

        // Check if already enrolled
        $alreadyEnrolled = CourseEnroll::where('student_id', $student->id)
                            ->where('course_id', $course->id)
                            ->exists();
        if ($alreadyEnrolled) {
            return redirect()->back()->withErrors(['You are already enrolled in this course.']);
        }

        // Check seat availability
        $enrolledCount = CourseEnroll::where('course_id', $course->id)->count();
        if ($enrolledCount >= $course->max_seats) {
            return redirect()->back()->withErrors(['This course is already full.']);
        }

        // Create enrollment
        CourseEnroll::create([
            'student_id' => $student->id,
            'course_id'  => $course->id,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Enrolled successfully!');
    }
}
