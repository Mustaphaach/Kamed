@extends('admin.layout')

@section('title', __('messages.news'))
@section('page-title', __('messages.news_management'))
@section('page-subtitle', __('messages.create_manage_news'))

@section('content')
<div class="space-y-6">
    
    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">{{ __('messages.news_list') }}</h3>
            <p class="text-sm text-gray-500">{{ $actualites->total() }} {{ __('messages.total_news_count') }}</p>
        </div>
        <a href="{{ route('admin.actualites.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            {{ __('messages.new_news') }}
        </a>
    </div>

    <!-- Actualités Table -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-[#144586] to-[#1958ab] text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">{{ __('messages.image') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">{{ __('messages.title') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">{{ __('messages.author') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">{{ __('messages.publication_date') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">{{ __('messages.status') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">{{ __('messages.views') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($actualites as $actualite)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                @if($actualite->image)
                                    <img src="{{ Storage::url($actualite->image) }}" alt="" class="w-16 h-16 rounded-lg object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-lg bg-purple-100 flex items-center justify-center">
                                        <i class="fas fa-newspaper text-purple-600 text-xl"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-800">{{ $actualite->title }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ Str::limit($actualite->excerpt, 50) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600">{{ $actualite->author ?? 'N/A' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600">{{ $actualite->published_at?->format('d/m/Y') ?? __('messages.not_defined') }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($actualite->is_published)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        <i class="fas fa-check-circle mr-1"></i> {{ __('messages.published') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        <i class="fas fa-clock mr-1"></i> {{ __('messages.draft') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-semibold text-[#144586]">{{ $actualite->views }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.actualites.edit', $actualite) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="{{ __('messages.edit') }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.actualites.destroy', $actualite) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('messages.delete_news_confirm') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('messages.delete') }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fas fa-newspaper text-6xl mb-4 text-gray-300"></i>
                                    <p class="text-lg font-medium">{{ __('messages.no_news_found') }}</p>
                                    <p class="text-sm">{{ __('messages.create_first_news') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($actualites->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $actualites->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
