@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Product Details</h2>
    <a href="{{ route('products.index') }}"
       class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition duration-200">
        <i class="fa fa-arrow-left mr-1"></i> Back
    </a>
</div>

<div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
    <div class="mb-4">
        <p class="text-sm font-medium text-gray-500">Product Name</p>
        <p class="text-lg font-semibold text-gray-800">{{ $product->name }}</p>
    </div>

    <div>
        <p class="text-sm font-medium text-gray-500">Details</p>
        <p class="text-gray-700 leading-relaxed">{{ $product->detail }}</p>
    </div>
</div>
@endsection
