@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white shadow-md rounded-lg p-6 animate-fadeInSlide">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Products</h2>
        @can('product-create')
        <a href="{{ route('products.create') }}"
           class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow hover:bg-green-700 transition duration-200">
            <i class="fa fa-plus mr-2"></i> Create New Product
        </a>
        @endcan
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-md border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border-b">No</th>
                    <th class="px-4 py-2 border-b">Name</th>
                    <th class="px-4 py-2 border-b">Details</th>
                    <th class="px-4 py-2 border-b text-center" width="200px">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-4 py-2 border-b text-center">{{ ++$i }}</td>
                    <td class="px-4 py-2 border-b">{{ $product->name }}</td>
                    <td class="px-4 py-2 border-b">{{ $product->detail }}</td>
                    <td class="px-4 py-2 border-b text-center">
                        <form action="{{ route('products.destroy',$product->id) }}" method="POST" class="inline-flex gap-1">
                            <a href="{{ route('products.show',$product->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white text-xs font-medium rounded hover:bg-blue-600 transition">
                                <i class="fa-solid fa-list mr-1"></i> Show
                            </a>
                            @can('product-edit')
                            <a href="{{ route('products.edit',$product->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600 transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>
                            @endcan
                            @csrf
                            @method('DELETE')
                            @can('product-delete')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')"
                                    class="px-3 py-1 bg-red-500 text-white text-xs font-medium rounded hover:bg-red-600 transition">
                                <i class="fa-solid fa-trash mr-1"></i> Delete
                            </button>
                            @endcan
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {!! $products->links() !!}
    </div>

    <p class="text-center text-gray-500 text-sm mt-6">
        <small>Tutorial by ItSolutionStuff.com</small>
    </p>
</div>
@endsection
