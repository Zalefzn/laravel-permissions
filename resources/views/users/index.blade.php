@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Users Management</h2>
    <a href="{{ route('users.create') }}"
       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow">
        <i class="fa fa-plus mr-2"></i> Create New User
    </a>
</div>

@session('success')
    <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded-lg">
        {{ $value }}
    </div>
@endsession

<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Roles</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach ($data as $key => $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-sm text-gray-700">{{ ++$i }}</td>
                    <td class="px-4 py-2 text-sm text-gray-800 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-2 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-2">
                        @if(!empty($user->getRoleNames()))
                            @foreach($user->getRoleNames() as $v)
                                <span class="inline-block px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded">{{ $v }}</span>
                            @endforeach
                        @endif
                    </td>
                    <td class="px-4 py-2 text-sm space-x-2">
                        <a href="{{ route('users.show',$user->id) }}"
                           class="inline-flex items-center px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium shadow">
                            <i class="fa-solid fa-list mr-1"></i> Show
                        </a>
                        <a href="{{ route('users.edit',$user->id) }}"
                           class="inline-flex items-center px-3 py-1 bg-indigo-500 hover:bg-indigo-600 text-white rounded text-xs font-medium shadow">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="inline-block"
                              onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-medium shadow">
                                <i class="fa-solid fa-trash mr-1"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $data->links('pagination::tailwind') }}
</div>

<p class="text-center text-gray-500 text-sm mt-6">
    <small>Tutorial by ItSolutionStuff.com</small>
</p>
@endsection
