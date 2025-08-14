@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 animate-fadeInSlide">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail Role</h2>
        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg shadow hover:bg-gray-700 transition duration-200">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="border-t border-gray-200 pt-4 space-y-4">
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase">Nama Role</h3>
            <p class="mt-1 text-lg text-gray-800">{{ $role->name }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase">Permissions</h3>
            <div class="mt-2 flex flex-wrap gap-2">
                @if(!empty($rolePermissions))
                    @foreach($rolePermissions as $v)
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full shadow-sm">
                            {{ $v->name }}
                        </span>
                    @endforeach
                @else
                    <span class="text-gray-500 italic">Tidak ada permissions</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
