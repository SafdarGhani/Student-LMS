@extends('layouts.dashlite')

@section('content')
<div class="container-fluid mt-4">
    <h3 class="mb-3">Enrolled Courses</h3>

    <div class="d-flex justify-content-between mb-3">
        <!-- Search + Filter Form -->
        <form method="GET" action="{{ route('course-enroll.index') }}" class="d-flex gap-2 w-75">
            <!-- Search -->
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control w-25" placeholder="Search student...">

            <!-- Filter by Course -->
            <select name="course_id" class="form-select w-25">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" 
                        {{ request('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>

            <!-- Buttons -->
            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="{{ route('course-enroll.index') }}" class="btn btn-secondary">Reset</a>
        </form>

        <!-- Add New Enrollment -->
        <a href="{{ route('course-enroll.create') }}" class="btn btn-success">
            + Enroll Student
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrolls as $enroll)
                   <tr>
                    <td>{{ $enroll->student->user->name }}</td>
                    <td>{{ $enroll->course->name }}</td>
                    <td>
                        <a href="{{ route('course-enroll.edit', $enroll->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                    <td>
                        <form action="{{ route('course-enroll.destroy', $enroll->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                   </tr>
                @empty
                   <tr>
                       <td colspan="4" class="text-center text-muted">No enrollments found.</td>
                   </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        {{ $enrolls->links() }}
    </div>
</div>
@endsection
