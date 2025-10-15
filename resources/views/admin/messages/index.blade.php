@extends('admin.layout')

@section('title', __('messages.contact_messages'))
@section('page-title', __('messages.contact_messages'))
@section('page-subtitle', __('messages.manage_contact_messages'))

@section('content')
<div class="space-y-6">
    
    <!-- Header with Filters -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">{{ __('messages.received_messages') }}</h3>
            <p class="text-sm text-gray-500">
                {{ $messages->total() }} {{ __('messages.messages_total') }} · 
                <span class="text-red-600 font-semibold">{{ $unreadCount }} {{ __('messages.unread') }}</span>
            </p>
        </div>
        
        <form method="GET" class="flex items-center space-x-2">
            <select name="filter" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                <option value="">{{ __('messages.all_messages') }}</option>
                <option value="unread" {{ request('filter') == 'unread' ? 'selected' : '' }}>{{ __('messages.unread_messages') }}</option>
                <option value="read" {{ request('filter') == 'read' ? 'selected' : '' }}>{{ __('messages.read_messages') }}</option>
            </select>
        </form>
    </div>

    <!-- Messages List -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="divide-y divide-gray-200">
            @forelse($messages as $message)
                <div class="p-6 hover:bg-gray-50 transition {{ !$message->is_read ? 'bg-blue-50' : '' }}">
                    <div class="flex items-start space-x-4">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($message->name, 0, 2)) }}
                            </div>
                        </div>

                        <!-- Message Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800">{{ $message->name }}</h4>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-envelope mr-1"></i> {{ $message->email }}
                                        @if($message->phone)
                                            · <i class="fas fa-phone mr-1"></i> {{ $message->phone }}
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if(!$message->is_read)
                                        <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full">
                                            {{ __('messages.new') }}
                                        </span>
                                    @endif
                                    <span class="text-sm text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            @if($message->subject)
                                <p class="text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-tag mr-1"></i> {{ $message->subject }}
                                </p>
                            @endif

                            <p class="text-gray-700">{{ Str::limit($message->message, 200) }}</p>

                            <!-- Actions -->
                            <div class="flex items-center space-x-3 mt-4">
                                <a href="{{ route('admin.messages.show', $message) }}" class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i> {{ __('messages.view_details') }}
                                </a>
                                
                                @if(!$message->is_read)
                                    <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-700 text-sm font-medium">
                                            <i class="fas fa-check mr-1"></i> {{ __('messages.mark_as_read') }}
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('messages.delete_message_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                        <i class="fas fa-trash mr-1"></i> {{ __('messages.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium text-gray-500">{{ __('messages.no_messages_found') }}</p>
                    <p class="text-sm text-gray-400">{{ __('messages.contact_messages_appear_here') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
