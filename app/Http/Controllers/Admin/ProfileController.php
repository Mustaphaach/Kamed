<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the admin profile page
     */
    public function index()
    {
        return view('admin.profile.index', [
            'admin' => auth()->user()
        ]);
    }

    /**
     * Update admin profile information
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username,' . auth()->id()],
            'phone' => ['nullable', 'string', 'max:20'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
        ]);

        $user = auth()->user();

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path('storage/' . $user->profile_picture))) {
                unlink(public_path('storage/' . $user->profile_picture));
            }

            // Store new profile picture
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $user->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès!');
    }

    /**
     * Update admin password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Mot de passe changé avec succès!');
    }

    /**
     * Remove profile picture
     */
    public function removeProfilePicture()
    {
        $user = auth()->user();
        
        if ($user->profile_picture) {
            // Delete the file
            if (file_exists(public_path('storage/' . $user->profile_picture))) {
                unlink(public_path('storage/' . $user->profile_picture));
            }
            
            // Update database
            $user->update(['profile_picture' => null]);
        }
        
        return back()->with('success', 'Photo de profil supprimée avec succès!');
    }

    /**
     * Show admin settings page
     */
    public function settings()
    {
        return view('admin.profile.settings', [
            'admin' => auth()->user()
        ]);
    }

    /**
     * Update admin settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'notifications_enabled' => ['nullable', 'boolean'],
            'email_notifications' => ['nullable', 'boolean'],
            'new_messages_notification' => ['nullable', 'boolean'],
            'new_products_notification' => ['nullable', 'boolean'],
            'items_per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
            'language' => ['nullable', 'string', 'in:fr,ar,en'],
            'timezone' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        
        // Get current settings or initialize empty array
        $settings = $user->settings ?? [];
        
        // Merge new settings with existing ones
        $settings = array_merge($settings, $validated);
        
        // Save to database
        $user->update(['settings' => $settings]);
        
        return back()->with('success', 'Paramètres mis à jour avec succès!');
    }
}
