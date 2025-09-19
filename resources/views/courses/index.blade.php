@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">
    <div class="container-fluid mt-4">
    <h3 class="mb-3">Courses Table</h3>

    
    @can('create course')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Create Courses
        </a>
    </div>
    @endcan

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Max_seats</th>
                    <th>Avaiable seats</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                   <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->max_seats }}</td>
                    <td>{{ $course->max_seats - $course->enrollments_count }}</td>
                    <td>
                        @can('edit course')
                            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endcan
                     </td>
                     <td>
                        @can('delete course')
                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                   </tr>
                @endforeach
            </tbody>
        </table>
        {{$courses->links()}}
    </div>
</div>

    </div>
@endsection

