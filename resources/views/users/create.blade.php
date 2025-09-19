@extends('layouts.dashlite')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Add User</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            {{-- Name --}}
            <label for="name" class="form-label">Name:</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   value="{{ old('name') }}" 
                   class="form-control @error('name') is-invalid @enderror" 
                   placeholder="Enter Name" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            {{-- Email --}}
            <label for="email" class="form-label mt-2">Email:</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   value="{{ old('email') }}" 
                   class="form-control @error('email') is-invalid @enderror" 
                   placeholder="Enter Email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            {{-- Password --}}
            <label for="password" class="form-label mt-2">Password:</label>
            <input type="password" 
                   name="password" 
                   id="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   placeholder="Enter Password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            {{-- Confirm Password --}}
            <label for="password_confirmation" class="form-label mt-2">Confirm Password:</label>
            <input type="password" 
                   name="password_confirmation" 
                   id="password_confirmation" 
                   class="form-control" 
                   placeholder="Confirm Password" required>

            {{-- Role Dropdown --}}
            <label for="role" class="form-label mt-2">Role:</label>
            <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                <option value="">-- Select Role --</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') == $role ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div> 

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
