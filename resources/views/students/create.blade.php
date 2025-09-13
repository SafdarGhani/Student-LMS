@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">

        @section('content')
<div class="container mt-4">
    <h3 class="mb-3">Add Students</h3>

    <form action="{{ route('students.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
  
        <!-- User ID -->
         <div class="mb-3">
            {{-- <label for="user_id" class="form-label">User</label> --}}
            <label for="name" class="form-label">Name:</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
            
             <label for="name" class="form-label">Email:</label>
            <input type="text" name="email" id="eamil" class="form-control" placeholder="Enter Email" required>

             <label for="name" class="form-label">Password:</label>
            <input type="password" name="passowrd" id="password" class="form-control" placeholder="Enter password" required>
        </div> 

        <!-- Roll Number -->
        <div class="mb-3">
            <label for="roll_number" class="form-label">Roll Number</label>
            <input type="text" name="roll_number" id="roll_number" class="form-control" placeholder="Enter Roll Number" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Save</button>

     

    </form>

    </div>
@endsection 



