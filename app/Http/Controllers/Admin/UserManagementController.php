<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->has('role') && $request->role !== '') {
            if ($request->role === 'admin') {
                $query->where('is_admin', true);
            } elseif ($request->role === 'customer') {
                $query->where('is_admin', false);
            }
        }

        // Date filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $users = $query->latest()->paginate(20);

        // Statistics for the filtered results
        $filtered_stats = [
            'total' => $query->count(),
            'admins' => User::where('is_admin', true)->count(),
            'customers' => User::where('is_admin', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'filtered_stats'));
    }

    /**
     * Display the specified user with analytics
     */
    public function show(User $user)
    {
        // Load relationships
        $user->load(['orders.items.product', 'cartItems.product']);

        // Order counts by status
        $orders_count = $user->orders()->count();
        $orders_pending = $user->orders()->where('status', 'pending')->count();
        $orders_processing = $user->orders()->where('status', 'processing')->count();
        $orders_completed = $user->orders()->where('status', 'completed')->count();
        $orders_cancelled = $user->orders()->where('status', 'cancelled')->count();

        // Financial statistics
        $total_spent = $user->orders()->where('status', '!=', 'cancelled')->sum('total') ?? 0;
        $average_order = $user->orders()->where('status', '!=', 'cancelled')->avg('total') ?? 0;

        // Cart information
        $cart_items_count = $user->cartItems()->count();
        $cart_items = $user->cartItems;

        // Order history with pagination
        $orders = $user->orders()->with('items.product')->latest()->paginate(10);

        return view('admin.users.show', compact(
            'user',
            'orders_count',
            'orders_pending',
            'orders_processing',
            'orders_completed',
            'orders_cancelled',
            'total_spent',
            'average_order',
            'cart_items_count',
            'cart_items',
            'orders'
        ));
    }

    /**
     * Toggle admin status
     */
    public function toggleAdmin(User $user)
    {
        // Prevent toggling own admin status
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre statut administrateur.');
        }

        $user->update([
            'is_admin' => !$user->is_admin,
        ]);

        $status = $user->is_admin ? 'administrateur' : 'utilisateur normal';
        return back()->with('success', "Utilisateur mis à jour en tant que {$status}.");
    }

    /**
     * Reset user password (Admin only)
     */
    public function resetPassword(User $user)
    {
        // Prevent resetting own password this way
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Utilisez votre page de profil pour changer votre propre mot de passe.');
        }

        // Generate a random password
        $newPassword = 'User' . rand(1000, 9999) . '!';
        
        // Update user password
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        // Return success with the new password (admin will need to communicate this to user)
        return back()->with('success', "Mot de passe réinitialisé avec succès!")
                     ->with('new_password', $newPassword)
                     ->with('user_email', $user->email);
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // Prevent deleting own account
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Prevent deleting if user has orders
        if ($user->orders()->exists()) {
            return back()->with('error', 'Impossible de supprimer un utilisateur avec des commandes. Désactivez-le plutôt.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Export users to CSV
     */
    public function export()
    {
        $users = User::all();
        
        $filename = 'users_export_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Nom', 'Email', 'Username', 'Téléphone', 'Rôle', 'Date inscription']);
            
            // Data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->username,
                    $user->phone,
                    $user->is_admin ? 'Admin' : 'Client',
                    $user->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
