@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Update Courses</h3>

    <form action="{{ route('courses.update', $course->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $course->name }}" placeholder="Update name" required>
        </div> 

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4" placeholder="Enter Description" required>{{ $course->description }}</textarea>
        </div>

        <!-- Max Seats -->
        <div class="mb-3">
            <label for="max_seats" class="form-label">Max Seats:</label>
            <input type="number" name="max_seats" id="max_seats" class="form-control" value="{{ $course->max_seats }}" placeholder="Enter max seats" required>
        </div> 

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
