@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Update Courses</h3>

    {{-- Global Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops! Something went wrong.</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.update', $course->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name', $course->name) }}" 
                   placeholder="Update name" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div> 

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" 
                      id="description" 
                      class="form-control @error('description') is-invalid @enderror" 
                      rows="4" 
                      placeholder="Enter Description" required>{{ old('description', $course->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Max Seats -->
        <div class="mb-3">
            <label for="max_seats" class="form-label">Max Seats:</label>
            <input type="number" 
                   name="max_seats" 
                   id="max_seats" 
                   class="form-control @error('max_seats') is-invalid @enderror" 
                   value="{{ old('max_seats', $course->max_seats) }}" 
                   placeholder="Enter max seats" required>
            @error('max_seats')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div> 

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
