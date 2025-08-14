@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail User</h2>
        <a href="{{ route('users.index') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="space-y-4">
            <div>
                <span class="text-sm font-semibold text-gray-500">Name</span>
                <p class="text-lg font-medium text-gray-800">{{ $user->name }}</p>
            </div>
            <div>
                <span class="text-sm font-semibold text-gray-500">Email</span>
                <p class="text-lg font-medium text-gray-800">{{ $user->email }}</p>
            </div>
            <div>
                <span class="text-sm font-semibold text-gray-500">Roles</span>
                <div class="mt-1 flex flex-wrap gap-2">
                    @if(!empty($user->getRoleNames()))
                        @foreach($user->getRoleNames() as $v)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $v }}
                            </span>
                        @endforeach
                    @else
                        <span class="text-gray-500 italic">No role assigned</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
