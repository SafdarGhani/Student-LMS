@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">
    <div class="container-fluid mt-4">
    <h3 class="mb-3">Enrolled Courses</h3>

    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('course-enroll.create') }}" class="btn btn-primary">
        Enroll your Course
    </a>
</div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Student_id</th>
                    <th>Course_id</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($enrolls as $enroll)
                   <tr>
                    <td>{{ $enroll->student->user->name }}</td>
                    <td>{{ $enroll->course->name }}</td>
                    <td>
                         <a href="{{ route('course-enroll.edit', $enroll->id) }}" class="btn btn-sm btn-warning">Edit</a>
                     </td>
                     <td>
                        <form action="{{ route('course-enroll.destroy', $enroll->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                   </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

    </div>
@endsection

