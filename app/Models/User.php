<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'profile_picture',
        'settings',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'settings' => 'array',
            'is_admin' => 'boolean',
        ];
    }
    
    /**
     * Get the profile picture URL or default avatar
     */
    public function getProfilePictureUrlAttribute(): string
    {
        if ($this->profile_picture) {
            // Check if file exists in storage
            if (\Storage::disk('public')->exists($this->profile_picture)) {
                return asset('storage/' . $this->profile_picture);
            }
        }
        
        // Return default avatar with initials
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=144586&background=b4975a&bold=true&size=200';
    }
    
    /**
     * Get the user's cart items
     */
    public function cartItems()
    {
        return $this->hasMany(\App\Models\CartItem::class);
    }
    
    /**
     * Get the user's orders
     */
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }
}
