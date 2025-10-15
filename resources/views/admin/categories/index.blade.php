@extends('admin.layout')

@section('title', __('messages.categories'))
@section('page-title', __('messages.categories_management'))
@section('page-subtitle', __('messages.organize_products_categories'))

@section('content')
<div class="space-y-6">
    
    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">{{ __('messages.categories_list') }}</h3>
            <p class="text-sm text-gray-500">{{ $categories->total() }} {{ __('messages.total_categories_count') }}</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            {{ __('messages.new_category') }}
        </a>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white text-2xl" style="background: {{ $category->color }}">
                            <i class="fas {{ $category->icon ?? 'fa-folder' }}"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">{{ $category->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $category->products_count }} {{ __('messages.products') }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $category->is_active ? __('messages.active') : __('messages.inactive') }}
                    </span>
                </div>

                @if($category->description)
                    <p class="text-sm text-gray-600 mb-4">{{ Str::limit($category->description, 80) }}</p>
                @endif

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <span class="text-sm text-gray-500">{{ __('messages.order') }}: {{ $category->order }}</span>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('messages.delete_category_confirm') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-12">
                <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium text-gray-500">{{ __('messages.no_categories_found') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="bg-white rounded-2xl shadow-lg p-4">
            {{ $categories->links() }}
        </div>
    @endif

</div>
@endsection
