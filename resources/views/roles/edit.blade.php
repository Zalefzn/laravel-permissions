@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Role</h2>
        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-sm font-medium transition">
            <i class="fa fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800">
            <strong class="block mb-1">Whoops!</strong>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('roles.update', $role->id) }}" class="bg-white shadow-md rounded-lg p-6">
        @csrf
        @method('PUT')

        <!-- Role Name -->
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
            <input type="text" name="name" value="{{ $role->name }}"
                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 transition text-sm p-2"
                   placeholder="Enter role name">
        </div>

        <!-- Permissions -->
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-3">Permissions</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                @foreach($permission as $value)
                    <label class="flex items-center space-x-2 p-2 border rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox"
                               name="permission[{{$value->id}}]"
                               value="{{$value->id}}"
                               {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }}
                               class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">{{ $value->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-center">
            <button type="submit"
                    class="inline-flex items-center px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Update Role
            </button>
        </div>
    </form>
</div>
@endsection
