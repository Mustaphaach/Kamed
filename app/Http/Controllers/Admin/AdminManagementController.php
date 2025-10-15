<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminManagementController extends Controller
{
    /**
     * Display a listing of admins
     */
    public function index()
    {
        $admins = User::where('is_admin', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * Store a newly created admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_admin'] = true;

        User::create($validated);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur créé avec succès!');
    }

    /**
     * Show the form for editing the specified admin
     */
    public function edit(User $admin)
    {
        // Prevent editing yourself through this interface
        if ($admin->id === auth()->id()) {
            return redirect()->route('admin.profile.index')
                ->with('info', 'Utilisez la page de profil pour modifier vos propres informations.');
        }

        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * Update the specified admin
     */
    public function update(Request $request, User $admin)
    {
        // Prevent editing yourself through this interface
        if ($admin->id === auth()->id()) {
            return redirect()->route('admin.profile.index')
                ->with('info', 'Utilisez la page de profil pour modifier vos propres informations.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username,' . $admin->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_admin' => ['required', 'boolean'],
        ]);

        // Update password only if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['required', 'confirmed', Password::defaults()],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $admin->update($validated);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur mis à jour avec succès!');
    }

    /**
     * Remove the specified admin
     */
    public function destroy(User $admin)
    {
        // Prevent deleting yourself
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte!');
        }

        // Ensure at least one admin remains
        $adminCount = User::where('is_admin', true)->count();
        if ($adminCount <= 1) {
            return back()->with('error', 'Impossible de supprimer le dernier administrateur!');
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur supprimé avec succès!');
    }
}
