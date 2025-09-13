@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Available Courses</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error Message --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        @foreach($courses as $course)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->name }}</h5>
                        <p class="card-text">{{ $course->description }}</p>
                        <p><strong>Max Seats:</strong> {{ $course->max_seats }}</p>
                        <p><strong>Enrolled:</strong> {{ $course->enrollments_count }}</p>

                        @if($course->enrollments_count >= $course->max_seats)
                            <button class="btn btn-secondary" disabled>Course Full</button>
                        @elseif(in_array($course->id, $enrolledCourseIds))
                            <button class="btn btn-success" disabled>Already Enrolled</button>
                        @else
                            <form action="{{ route('student.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">Enroll Now</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
