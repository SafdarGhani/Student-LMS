@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">

        @section('content')
<div class="container mt-4">
    <h3 class="mb-3">Add Courses</h3>

    <form action="{{ route('courses.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        
        <!-- User ID -->
         <div class="mb-3">
            {{-- <label for="user_id" class="form-label">User</label> --}}
            <label for="name" class="form-label">Name:</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
            
            
            <label for="description" class="form-label">Description:</label>
            <textarea name="description" id="description" class="form-control" rows="4" placeholder="Enter Description" required></textarea>
        
                    
                {{--Max-seats--}}
             <label for="max_seats" class="form-label">Max Seats:</label>
            <input type="number" name="max_seats" id="max_seats" class="form-control" placeholder="Enter max seats" required>



        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Save</button>
    </form>

    </div>
@endsection

