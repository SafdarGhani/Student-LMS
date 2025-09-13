@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Update Enrollment</h3>

    <form action="{{ route('course-enroll.update', $enroll->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        {{-- Student --}}
        <div class="mb-3">
            <label for="student_id" class="form-label">Select Student</label>
            <select name="student_id" id="student_id" class="form-control" required>
                <option value="">-- Choose Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" 
                        {{ $student->id == $enroll->student_id ? 'selected' : '' }}>
                        {{ $student->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Course --}}
        <div class="mb-3">
            <label for="course_id" class="form-label">Select Course</label>
            <select name="course_id" id="course_id" class="form-control" required>
                <option value="">-- Choose Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" 
                        {{ $course->id == $enroll->course_id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
