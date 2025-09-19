@extends('layouts.dashlite')

@section('content')
    <div class="container-fluid">
    <div class="container-fluid mt-4">
    <h3 class="mb-3">Role</h3>
        @can('create role')
            <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                Add a Role
            </a>
        </div>
        @endcan

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th colspan="2" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                        {{-- @if($role->name != 'student') --}}
                   <tr>
                    <td>{{ $role->name }}</td>
                
                  
                    <td>
                         {{-- @can('assign permission') --}}
                             <a href="{{ route('roles.permissions.edit', $role->id) }}" class="btn btn-sm btn-warning">Permission Assing</a>
                         {{-- @endcan --}}

                         @can('edit role')
                             <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-warning">Edit</a>
                         @endcan
                     </td>
                     <td>
                        @can('delete role')
                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                        @endcan
                            
                    </td>
                   </tr>
                         {{-- @endif --}}
                @endforeach
            </tbody>
        </table>
        {{ $roles->links() }}

    </div>
</div>

    </div>
@endsection

