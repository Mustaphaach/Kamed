@extends('admin.layout')

@section('title', __('messages.dashboard'))
@section('page-title', __('messages.dashboard'))
@section('page-subtitle', __('messages.dashboard_overview'))

@section('content')
<div class="space-y-6">
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Products -->
        <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium mb-1">{{ __('messages.total_products') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_products'] }}</h3>
                    <p class="text-blue-100 text-xs mt-2">{{ $stats['active_products'] }} {{ __('messages.active') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-box text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="stat-card bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium mb-1">{{ __('messages.total_users') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_users'] }}</h3>
                    <p class="text-indigo-100 text-xs mt-2">{{ $stats['new_users_this_month'] }} {{ __('messages.this_month') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-users text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Actualités -->
        <div class="stat-card bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium mb-1">{{ __('messages.total_news') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_actualites'] }}</h3>
                    <p class="text-purple-100 text-xs mt-2">{{ $stats['published_actualites'] }} {{ __('messages.published') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-newspaper text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="stat-card bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">{{ __('messages.messages') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_messages'] }}</h3>
                    <p class="text-green-100 text-xs mt-2">
                        <span class="bg-white/30 px-2 py-1 rounded-full">{{ $stats['unread_messages'] }} {{ __('messages.unread') }}</span>
                    </p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-envelope text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row - Users & Orders -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Orders -->
        <div class="stat-card bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium mb-1">{{ __('messages.orders') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_orders'] ?? 0 }}</h3>
                    <p class="text-yellow-100 text-xs mt-2">{{ $stats['pending_orders'] ?? 0 }} {{ __('messages.pending') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-shopping-cart text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="stat-card bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-100 text-sm font-medium mb-1">{{ __('messages.total_revenue') }}</p>
                    <h3 class="text-4xl font-bold">{{ number_format($stats['total_revenue'] ?? 0, 2) }} MAD</h3>
                    <p class="text-teal-100 text-xs mt-2">{{ $stats['completed_orders'] ?? 0 }} {{ __('messages.completed') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-coins text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- New Users Today -->
        <div class="stat-card bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm font-medium mb-1">{{ __('messages.new_today') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['new_users_today'] }}</h3>
                    <p class="text-pink-100 text-xs mt-2">{{ $stats['new_users_this_week'] }} {{ __('messages.this_week') }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-user-plus text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="stat-card bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium mb-1">{{ __('messages.categories') }}</p>
                    <h3 class="text-4xl font-bold">{{ $stats['total_categories'] }}</h3>
                    <p class="text-orange-100 text-xs mt-2">{{ __('messages.low_stock') }}: {{ $stats['low_stock_products'] }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <i class="fas fa-tags text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Products by Category Chart -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.products_by_category') }}</h3>
                <i class="fas fa-chart-pie text-[#144586]"></i>
            </div>
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Monthly Activity Chart -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.monthly_activity') }}</h3>
                <i class="fas fa-chart-line text-[#144586]"></i>
            </div>
            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- User Registration Chart -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">{{ __('messages.user_registrations_7_days') }}</h3>
            <i class="fas fa-user-plus text-indigo-600"></i>
        </div>
        <div class="chart-container">
            <canvas id="userRegistrationChart"></canvas>
        </div>
    </div>

    <!-- Content Rows -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.recent_users') }}</h3>
                <a href="{{ route('admin.users.index') }}" class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                    {{ __('messages.view_all') }} <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recent_users as $user)
                    <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                        <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-600 truncate">{{ $user->email }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                                @if($user->is_admin)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">{{ __('messages.admin') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">{{ __('messages.no_recent_users') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Actualités -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.recent_news') }}</h3>
                <a href="{{ route('admin.actualites.index') }}" class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                    {{ __('messages.view_all') }} <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recent_actualites as $actualite)
                    <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                        @if($actualite->image)
                            <img src="{{ Storage::url($actualite->image) }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-newspaper text-purple-600"></i>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $actualite->title }}</p>
                            <p class="text-xs text-gray-500">{{ $actualite->created_at->diffForHumans() }}</p>
                            <span class="text-xs px-2 py-1 rounded-full {{ $actualite->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $actualite->is_published ? __('messages.published') : __('messages.draft') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">{{ __('messages.no_recent_news') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.recent_messages') }}</h3>
                <a href="{{ route('admin.messages.index') }}" class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                    {{ __('messages.view_all') }} <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recent_messages as $message)
                    <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition {{ !$message->is_read ? 'bg-blue-50' : '' }}">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">{{ $message->name }}</p>
                            <p class="text-xs text-gray-600 truncate">{{ Str::limit($message->message, 40) }}</p>
                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                        </div>
                        @if(!$message->is_read)
                            <span class="w-3 h-3 bg-blue-500 rounded-full flex-shrink-0"></span>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">{{ __('messages.no_recent_messages') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Products -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.recent_products') }}</h3>
                <a href="{{ route('admin.products.index') }}" class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                    {{ __('messages.view_all') }} <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recent_products as $product)
                    <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-box text-blue-600"></i>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-sm font-bold text-[#144586]">{{ number_format($product->price, 2) }} MAD</span>
                                <span class="text-xs text-gray-500">{{ __('messages.stock') }}: {{ $product->stock }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">{{ __('messages.no_recent_products') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Stock Alerts -->
    @if($stock_alerts->count() > 0)
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">{{ __('messages.low_stock_alerts') }}</h3>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($stock_alerts as $product)
                <div class="border border-red-200 rounded-lg p-4 hover:shadow-md transition">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ $product->name }}</p>
                    <div class="mt-2 flex items-center justify-between">
                        <span class="text-xs text-gray-500">{{ $product->category->name }}</span>
                        <span class="text-sm font-bold text-red-600">{{ $product->stock }} {{ __('messages.remaining') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Top Viewed Actualités -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">{{ __('messages.most_viewed_news') }}</h3>
            <i class="fas fa-fire text-orange-500"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">{{ __('messages.title') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">{{ __('messages.author') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">{{ __('messages.date') }}</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">{{ __('messages.views') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($top_actualites as $actualite)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-800">{{ $actualite->title }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm text-gray-600">{{ $actualite->author ?? 'N/A' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm text-gray-600">{{ $actualite->published_at?->format('d/m/Y') ?? 'N/A' }}</p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-700">
                                    <i class="fas fa-eye mr-1"></i> {{ $actualite->views }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">{{ __('messages.no_data_available') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Category Chart
    const categoryChartEl = document.getElementById('categoryChart');
    if (categoryChartEl) {
        const categoryCtx = categoryChartEl.getContext('2d');
        const categoryData = @json($products_by_category);
        
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryData.map(item => item.name),
                datasets: [{
                    data: categoryData.map(item => item.count),
                    backgroundColor: categoryData.map(item => item.color),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Monthly Activity Chart
    const monthlyChartEl = document.getElementById('monthlyChart');
    if (monthlyChartEl) {
        const monthlyCtx = monthlyChartEl.getContext('2d');
        const monthlyData = @json($monthly_stats);
        
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [
                    {
                        label: '{{ __("messages.news") }}',
                        data: monthlyData.map(item => item.actualites),
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: '{{ __("messages.products") }}',
                        data: monthlyData.map(item => item.products),
                        borderColor: '#144586',
                        backgroundColor: 'rgba(20, 69, 134, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: '{{ __("messages.messages") }}',
                        data: monthlyData.map(item => item.messages),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: '{{ __("messages.users") }}',
                        data: monthlyData.map(item => item.users),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: '{{ __("messages.orders") }}',
                        data: monthlyData.map(item => item.orders),
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // User Registration Chart
    const userRegChartEl = document.getElementById('userRegistrationChart');
    if (userRegChartEl) {
        const userRegCtx = userRegChartEl.getContext('2d');
        const userRegData = @json($user_registrations);
        
        new Chart(userRegCtx, {
            type: 'bar',
            data: {
                labels: userRegData.map(item => item.date),
                datasets: [{
                    label: '{{ __("messages.new_registrations") }}',
                    data: userRegData.map(item => item.count),
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: '#6366f1',
                    borderWidth: 2,
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
