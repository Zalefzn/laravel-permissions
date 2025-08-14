@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Create New Role</h2>
        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded transition">
            <i class="fa fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    {{-- Error Message --}}
    @if ($errors->any())
        <div class="mb-4 p-4 rounded bg-red-100 border border-red-300 text-red-800">
            <strong>Whoops!</strong> There were some problems with your input.
            <ul class="list-disc pl-5 mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('roles.store') }}" class="space-y-6">
        @csrf
        {{-- Role Name --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Name:</label>
            <input type="text" name="name" placeholder="Enter role name"
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-400">
        </div>

        {{-- Permissions --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Permission:</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($permission as $value)
                    <label class="flex items-center space-x-2 bg-gray-50 px-3 py-2 rounded border hover:bg-gray-100 cursor-pointer">
                        <input type="checkbox" name="permission[{{$value->id}}]" value="{{$value->id}}" class="form-checkbox text-blue-600">
                        <span class="text-gray-800">{{ $value->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="text-center">
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded shadow transition">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Submit
            </button>
        </div>
    </form>
</div>
@endsection
