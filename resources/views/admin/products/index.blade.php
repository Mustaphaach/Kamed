@extends('admin.layout')

@section('title', __('messages.products'))
@section('page-title', __('messages.products_management'))
@section('page-subtitle', __('messages.manage_product_catalog'))

@section('content')
<div class="space-y-6">
    
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">{{ __('messages.products_list') }}</h3>
            <p class="text-sm text-gray-500">{{ $products->total() }} {{ __('messages.total_products_count') }}</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <!-- Filter by Category -->
            <form method="GET" class="flex items-center space-x-2">
                <select name="category_id" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                    <option value="">{{ __('messages.all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </form>
            
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                {{ __('messages.new_product') }}
            </a>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-105">
                <!-- Product Image -->
                <div class="relative h-48 bg-gray-100">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200">
                            <i class="fas fa-box text-6xl text-blue-300"></i>
                        </div>
                    @endif
                    
                    <!-- Badge -->
                    @if($product->badge)
                        <span class="absolute top-3 right-3 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">
                            {{ $product->badge }}
                        </span>
                    @endif
                    
                    <!-- Status -->
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-500 text-white' : 'bg-gray-500 text-white' }}">
                        {{ $product->is_active ? __('messages.active') : __('messages.inactive') }}
                    </span>
                </div>

                <!-- Product Info -->
                <div class="p-4">
                    <span class="text-xs font-medium text-[#144586] bg-blue-50 px-2 py-1 rounded">
                        {{ $product->category->name }}
                    </span>
                    <h4 class="text-lg font-bold text-gray-800 mt-2 line-clamp-2">{{ $product->name }}</h4>
                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $product->description }}</p>
                    
                    <div class="flex items-center justify-between mt-4">
                        <div>
                            <span class="text-2xl font-bold text-[#144586]">{{ number_format($product->price, 2) }} MAD</span>
                            <span class="text-xs text-gray-500">/{{ $product->unit }}</span>
                        </div>
                        <div class="text-sm">
                            <span class="text-gray-500">{{ __('messages.stock') }}:</span>
                            <span class="font-bold {{ $product->stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $product->stock }}
                            </span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 text-center px-4 py-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            <i class="fas fa-edit"></i> {{ __('messages.edit') }}
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('messages.delete_product_confirm') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-12">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium text-gray-500">{{ __('messages.no_products_found') }}</p>
                <p class="text-sm text-gray-400">{{ __('messages.add_first_product') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="bg-white rounded-2xl shadow-lg p-4">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
