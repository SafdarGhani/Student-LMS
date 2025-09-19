@extends('layouts.dashlite')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Assign Permissions to Role: {{ $role->name }}</h2>

     @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif 

    <form action="{{ route('roles.permissions.update', $role->id) }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            @foreach($permissions as $permission)
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                    <span>{{ $permission->name }}</span>
                </label>
            @endforeach
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-green px-4 py-2 rounded">
                Save Permissions
            </button>
        </div>
    </form>
</div>
@endsection
