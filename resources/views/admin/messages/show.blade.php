@extends('admin.layout')

@section('title', 'Détails du Message')
@section('page-title', 'Détails du Message')
@section('page-subtitle', 'Message de ' . $message->name)

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <!-- Header -->
        <div class="flex items-start justify-between mb-8 pb-8 border-b border-gray-200">
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center text-white font-bold text-2xl">
                    {{ strtoupper(substr($message->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $message->name }}</h2>
                    <p class="text-gray-600 mt-1">
                        <i class="fas fa-envelope mr-1"></i> <a href="mailto:{{ $message->email }}" class="text-[#144586] hover:underline">{{ $message->email }}</a>
                    </p>
                    @if($message->phone)
                        <p class="text-gray-600 mt-1">
                            <i class="fas fa-phone mr-1"></i> <a href="tel:{{ $message->phone }}" class="text-[#144586] hover:underline">{{ $message->phone }}</a>
                        </p>
                    @endif
                </div>
            </div>
            
            <div class="text-right">
                @if($message->is_read)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 mb-2">
                        <i class="fas fa-check-circle mr-1"></i> Lu
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 mb-2">
                        <i class="fas fa-circle mr-1"></i> Non lu
                    </span>
                @endif
                <p class="text-sm text-gray-500">{{ $message->created_at->format('d/m/Y à H:i') }}</p>
                @if($message->read_at)
                    <p class="text-xs text-gray-400">Lu le {{ $message->read_at->format('d/m/Y à H:i') }}</p>
                @endif
            </div>
        </div>

        <!-- Subject -->
        @if($message->subject)
            <div class="mb-6">
                <label class="text-sm font-semibold text-gray-700 uppercase">Sujet</label>
                <p class="text-lg font-medium text-gray-800 mt-1">{{ $message->subject }}</p>
            </div>
        @endif

        <!-- Message Content -->
        <div class="mb-8">
            <label class="text-sm font-semibold text-gray-700 uppercase">Message</label>
            <div class="mt-2 p-6 bg-gray-50 rounded-lg">
                <p class="text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            <a href="{{ route('admin.messages.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
            
            <div class="flex items-center space-x-3">
                <a href="mailto:{{ $message->email }}" class="px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition">
                    <i class="fas fa-reply mr-2"></i> Répondre par Email
                </a>
                
                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-trash mr-2"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
