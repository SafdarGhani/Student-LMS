@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">

        @section('content')
<div class="container mt-4">
    <h3 class="mb-3">Add Role</h3>

    <form action="{{ route('roles.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
  
        <!-- User ID -->
         <div class="mb-3">
            {{-- <label for="user_id" class="form-label">User</label> --}}
            <label for="name" class="form-label">Name:</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
            
            
        </div> 


        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Save</button>

     

    </form>

    </div>
@endsection 



