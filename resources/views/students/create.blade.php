@extends('layouts.dashlite')

@section('content')
<div class="container-fluid">

    <div class="container mt-4">
        <h3 class="mb-3">Add Students</h3>

        {{-- Show global validation errors --}}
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

        <form action="{{ route('students.store') }}" method="POST" class="card p-4 shadow-sm">
            @csrf
  
            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Enter Name"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email"
                       name="email"
                       id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Enter Email"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Enter password"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password:</label>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="form-control"
                       placeholder="Confirm password"
                       required>
            </div>

            <!-- Roll Number -->
            <div class="mb-3">
                <label for="roll_number" class="form-label">Roll Number</label>
                <input type="text"
                       name="roll_number"
                       id="roll_number"
                       class="form-control @error('roll_number') is-invalid @enderror"
                       value="{{ old('roll_number') }}"
                       placeholder="Enter Roll Number"
                       required>
                @error('roll_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Save</button>
        </form>

    </div>
</div>
@endsection
