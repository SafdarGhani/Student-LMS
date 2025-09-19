@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">
    <div class="container-fluid mt-4">
    <h3 class="mb-3">Students Table</h3>

    
    @can('create student')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            Create Students
        </a>
    </div>
    @endcan

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>roll_number</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                   <tr>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>{{ $student->roll_number }}</td>
                    <td>
                        @can('edit student')
                         <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                         @endcan
                     </td>
                     <td>
                        @can('delete student')
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST">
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
        {{ $students->links() }}
    </div>
</div>

    </div>
@endsection

