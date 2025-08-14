@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Edit User</h2>
    <a href="{{ route('users.index') }}"
       class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow">
        <i class="fa fa-arrow-left mr-2"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
        <strong>Whoops!</strong> There were some problems with your input.
        <ul class="mt-2 list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('users.update', $user->id) }}" class="bg-white shadow rounded-lg p-6">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
        <input type="text" name="name" value="{{ $user->name }}" placeholder="Name"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ $user->email }}" placeholder="Email"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" name="password" placeholder="Password"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
        <p class="text-xs text-gray-500 mt-1">Leave blank if you don't want to change the password.</p>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
        <input type="password" name="confirm-password" placeholder="Confirm Password"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
        <select name="roles[]" multiple
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" {{ isset($userRole[$value]) ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple roles.</p>
    </div>

    <div class="text-right">
        <button type="submit"
                class="inline-flex items-center px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow">
            <i class="fa-solid fa-floppy-disk mr-2"></i> Submit
        </button>
    </div>
</form>

<p class="text-center text-gray-500 text-sm mt-6">
    <small>Tutorial by ItSolutionStuff.com</small>
</p>
@endsection
