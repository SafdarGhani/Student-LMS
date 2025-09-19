@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Update Role</h3>

    <form action="{{ route('roles.update', $role->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="form-control" 
                   value="{{ old('name', $role->name) }}" 
                   placeholder="Update name" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
