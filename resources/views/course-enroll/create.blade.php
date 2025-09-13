@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Enroll Student in Course</h3>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('course-enroll.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf  

        {{-- Student --}}
        <div class="mb-3">
            <label for="student_id" class="form-label">Select Student</label>
            <select name="student_id" id="student_id" class="form-control" required>
                <option value="">-- Choose Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->user->name }}
                    </option>
                @endforeach
            </select>
            @error('student_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        {{-- Course --}}
        <div class="mb-3">
            <label for="course_id" class="form-label">Select Course</label>
            <select name="course_id" id="course_id" class="form-control" required>
                <option value="">-- Choose Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('course_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Enroll</button>
    </form>
</div>
@endsection
