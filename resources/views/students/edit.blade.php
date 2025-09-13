@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Update Student</h3>

    <form action="{{ route('students.update', $student->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="form-control" 
                   value="{{ old('name', $student->user->name) }}" 
                   placeholder="Update name" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   class="form-control" 
                   value="{{ old('email', $student->user->email) }}" 
                   placeholder="Update email" required>
        </div>

        <!-- Password (leave blank if not changing) -->
        <div class="mb-3">
            <label for="password" class="form-label">Password (leave blank if not changing)</label>
            <input type="password" 
                   name="password" 
                   id="password" 
                   class="form-control" 
                   placeholder="Enter new password">
        </div>

        <!-- Roll Number -->
        <div class="mb-3">
            <label for="roll_number" class="form-label">Roll Number</label>
            <input type="text" 
                   name="roll_number" 
                   id="roll_number" 
                   class="form-control" 
                   value="{{ old('roll_number', $student->roll_number) }}" 
                   placeholder="Update roll number" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
