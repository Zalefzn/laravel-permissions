@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Edit Product</h2>
    <a href="{{ route('products.index') }}"
       class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition duration-200">
        <i class="fa fa-arrow-left mr-1"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
        <strong class="font-bold">Whoops!</strong>
        <p class="mt-1">There were some problems with your input:</p>
        <ul class="list-disc pl-5 mt-2 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product->id) }}" method="POST"
      class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>
        <input type="text" name="name" id="name" value="{{ $product->name }}"
               placeholder="Enter product name"
               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition duration-200">
    </div>

    <div class="mb-4">
        <label for="detail" class="block text-sm font-medium text-gray-700">Product Detail</label>
        <textarea name="detail" id="detail" rows="4" placeholder="Enter product details"
                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition duration-200">{{ $product->detail }}</textarea>
    </div>

    <div class="text-right">
        <button type="submit"
                class="px-5 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow hover:bg-green-700 transition duration-200">
            <i class="fa-solid fa-floppy-disk mr-1"></i> Update
        </button>
    </div>
</form>
@endsection
