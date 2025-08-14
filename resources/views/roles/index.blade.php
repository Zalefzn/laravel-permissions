@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Role Management</h2>
        @can('role-create')
        <a href="{{ route('roles.create') }}"
           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa fa-plus"></i> Create New Role
        </a>
        @endcan
    </div>

    <!-- Alert -->
    @session('success')
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
            {{ $value }}
        </div>
    @endsession

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700 w-20">No</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Name</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700 w-72">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $key => $role)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">{{ ++$i }}</td>
                    <td class="px-4 py-3 border-b font-medium text-gray-800">{{ $role->name }}</td>
                    <td class="px-4 py-3 border-b space-x-2">
                        <a href="{{ route('roles.show',$role->id) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                            <i class="fa-solid fa-list"></i> Show
                        </a>
                        @can('role-edit')
                        <a href="{{ route('roles.edit',$role->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        @endcan
                        @can('role-delete')
                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Are you sure want to delete this role?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {!! $roles->links('pagination::tailwind') !!}
    </div>
</div>
@endsection
