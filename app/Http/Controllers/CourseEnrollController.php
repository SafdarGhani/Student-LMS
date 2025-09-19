<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\CourseEnroll;
use Illuminate\Http\Request;

class CourseEnrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       // $enrolls = CourseEnroll::with(['student', 'student.user', 'course'])->paginate(5); // with relations
       // return view('course-enroll.index', compact('enrolls'));

        $query = CourseEnroll::with(['student', 'student.user', 'course']);

    if ($request->filled('search')) {
        $query->whereHas('student.user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('course_id')) {
        $query->where('course_id', $request->course_id);
    }

    $enrolls = $query->paginate(5)->appends($request->all());
    $courses = Course::all();

    return view('course-enroll.index', compact('enrolls', 'courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::get();
        return view('course-enroll.create', compact('students', 'courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'course_id'  => 'required|exists:courses,id',
    ]);

    // Course fetch karo
    $course = Course::findOrFail($request->course_id);

    // Current enrollments count
    $enrolledCount = CourseEnroll::where('course_id', $course->id)->count();

    // Check if seats are full
   if ($enrolledCount >= $course->max_seats) {
    return redirect()->back()
        ->withErrors(['course_id' => 'This course is already full.'])
        ->withInput();
}


    // Check duplicate enrollment (optional safety, already DB unique constraint hai)
    $alreadyEnrolled = CourseEnroll::where('student_id', $request->student_id)
                                   ->where('course_id', $course->id)
                                   ->exists();
    if ($alreadyEnrolled) {
        return redirect()->back()
            ->withErrors(['student_id' => 'This student is already enrolled in the course.'])
            ->withInput();
    }

    // Create enrollment
    CourseEnroll::create([
        'student_id' => $request->student_id,
        'course_id'  => $course->id,
    ]);

    return redirect()->route('course-enroll.index')
                     ->with('success', 'Course Enrolled Successfully');
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $enroll = CourseEnroll::findOrFail($id);
         $students = Student::with('user')->get();
        $courses = Course::get();
        return view('course-enroll.edit', compact('enroll', 'students', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
        ]);

        $enroll = CourseEnroll::findOrFail($id);

        $enroll->update([
            'student_id' => $request->student_id,
            'course_id'  => $request->course_id,
        ]);

        return redirect()->route('course-enroll.index')
                         ->with('success', 'Course Enrollment Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enroll = CourseEnroll::findOrFail($id);
        $enroll->delete();

        return redirect()->route('course-enroll.index')
                         ->with('success', 'Enrollment deleted successfully');
    }
}
