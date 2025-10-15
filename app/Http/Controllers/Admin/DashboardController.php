<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'total_actualites' => Actualite::count(),
            'published_actualites' => Actualite::where('is_published', true)->count(),
            'total_messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::unread()->count(),
            'total_users' => User::count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'total_customers' => User::where('is_admin', false)->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_users_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_users_this_month' => User::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'low_stock_products' => Product::where('stock', '<', 10)->count(),
        ];

        // Recent activities
        $recent_actualites = Actualite::latest()->take(5)->get();
        $recent_messages = ContactMessage::latest()->take(5)->get();
        $recent_products = Product::latest()->take(5)->get();
        $recent_users = User::latest()->take(10)->get();
        $recent_orders = Order::with('user')->latest()->take(5)->get();

        // Products by category for chart
        $products_by_category = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'count' => $category->products_count,
                    'color' => $category->color,
                ];
            });

        // Monthly statistics (last 6 months)
        $monthly_stats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthly_stats[] = [
                'month' => $month->format('M Y'),
                'actualites' => Actualite::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'products' => Product::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'messages' => ContactMessage::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'users' => User::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'orders' => Order::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }
        
        // User registration analytics (last 7 days)
        $user_registrations = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $user_registrations[] = [
                'date' => $date->format('d M'),
                'count' => User::whereDate('created_at', $date)->count(),
            ];
        }

        // Top viewed actualités
        $top_actualites = Actualite::where('is_published', true)
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        // Stock alerts
        $stock_alerts = Product::where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_actualites',
            'recent_messages',
            'recent_products',
            'recent_users',
            'recent_orders',
            'products_by_category',
            'monthly_stats',
            'user_registrations',
            'top_actualites',
            'stock_alerts'
        ));
    }
}

