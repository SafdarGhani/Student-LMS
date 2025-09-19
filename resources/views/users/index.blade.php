@extends('layouts.dashlite')

@section('content')
<div class="container-fluid mt-4">
    <h3 class="mb-3">User Table</h3>
    
    @can('create user')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            Create User
        </a>
    </div>
    @endcan

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                   <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @can('edit user')
                                @if(!$user->hasRole('admin')) 
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                @endif
                            @endcan
                        </td>
                        <td>
                            @can('delete user')
                                @if(!$user->hasRole('admin'))
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </td>
                   </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links() }}

    </div>
</div>
@endsection
