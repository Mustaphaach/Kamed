# Database Integration & Profile Picture Feature - Complete Guide ✅

## Overview
All admin profile data, settings, and profile pictures are now fully integrated with the MySQL database. Everything is stored persistently in the SQL database.

---

## 🗄️ Database Structure

### Users Table (Updated)
The `users` table now includes these columns:

| Column | Type | Description | Stored in DB |
|--------|------|-------------|--------------|
| `id` | bigint | Primary key | ✅ Yes |
| `name` | varchar(255) | Full name | ✅ Yes |
| `username` | varchar(255) | Username (nullable) | ✅ Yes |
| `email` | varchar(255) | Email address (unique) | ✅ Yes |
| `password` | varchar(255) | Hashed password | ✅ Yes |
| `phone` | varchar(20) | Phone number (nullable) | ✅ Yes |
| **`profile_picture`** | varchar(255) | Path to uploaded image | ✅ **NEW** |
| **`settings`** | json | User preferences as JSON | ✅ **NEW** |
| `is_admin` | boolean | Admin status | ✅ Yes |
| `email_verified_at` | timestamp | Email verification | ✅ Yes |
| `remember_token` | varchar(100) | Remember me token | ✅ Yes |
| `created_at` | timestamp | Account creation date | ✅ Yes |
| `updated_at` | timestamp | Last update | ✅ Yes |

### Migration Applied
```bash
php artisan migrate
```

Migration file: `2025_10_10_205930_add_profile_picture_and_settings_to_users_table.php`

---

## 📸 Profile Picture Feature

### How It Works
1. **Upload**: Admin uploads image (JPG, PNG, GIF)
2. **Validation**: Max 2MB file size
3. **Storage**: Saved to `storage/app/public/profile_pictures/`
4. **Database**: Path stored in `users.profile_picture` column
5. **Display**: Image accessible via `/storage/profile_pictures/filename.jpg`

### File Storage Structure
```
storage/
  app/
    public/
      profile_pictures/         ← Profile pictures stored here
        xyz123.jpg
        abc456.png
```

### Accessing Profile Pictures
```php
// In Blade templates
{{ $admin->profile_picture_url }}

// Returns either:
// - asset('storage/' . $admin->profile_picture)  // If uploaded
// - https://ui-avatars.com/api/?name=...         // Default avatar
```

### Upload Form
```html
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <input type="file" name="profile_picture" accept="image/*">
    <button type="submit">Enregistrer</button>
</form>
```

### Database Storage
```sql
-- Example record
UPDATE users 
SET profile_picture = 'profile_pictures/xyz123abc.jpg' 
WHERE id = 1;
```

---

## ⚙️ Settings Storage (JSON)

### Settings Structure
All admin preferences are stored as JSON in the `settings` column:

```json
{
  "items_per_page": 25,
  "language": "fr",
  "timezone": "Africa/Casablanca",
  "email_notifications": true,
  "new_messages_notification": true,
  "new_products_notification": false
}
```

### How It's Stored
```php
// ProfileController@updateSettings
$user->update(['settings' => $settings]);
```

### Database Storage
```sql
-- Example record
UPDATE users 
SET settings = '{"items_per_page":25,"language":"fr","email_notifications":true}' 
WHERE id = 1;
```

### Retrieving Settings
```php
// In Controller
$itemsPerPage = auth()->user()->settings['items_per_page'] ?? 10;

// In Blade
{{ $admin->settings['language'] ?? 'fr' }}
```

---

## 🔧 Model Configuration

### User Model Updates
```php
// app/Models/User.php

protected $fillable = [
    'name',
    'username',
    'email',
    'password',
    'phone',
    'profile_picture',   // ← Added
    'settings',          // ← Added
    'is_admin',
];

protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'settings' => 'array',      // ← JSON to array
        'is_admin' => 'boolean',
    ];
}

// Custom accessor for profile picture URL
public function getProfilePictureUrlAttribute(): string
{
    if ($this->profile_picture && file_exists(public_path('storage/' . $this->profile_picture))) {
        return asset('storage/' . $this->profile_picture);
    }
    
    return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=144586&background=b4975a&bold=true&size=200';
}
```

---

## 🎯 Controller Methods

### 1. Update Profile (with Picture Upload)
```php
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
        // Delete old profile picture
        if ($user->profile_picture && file_exists(public_path('storage/' . $user->profile_picture))) {
            unlink(public_path('storage/' . $user->profile_picture));
        }

        // Store new profile picture
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $validated['profile_picture'] = $path;
    }

    $user->update($validated);  // ← Saves to database

    return back()->with('success', 'Profil mis à jour avec succès!');
}
```

**What happens in the database:**
```sql
UPDATE users 
SET 
    name = 'Ahmed Bennani',
    email = 'ahmed@kamed.com',
    username = 'ahmed.ben',
    phone = '+212 612345678',
    profile_picture = 'profile_pictures/xyz123.jpg',
    updated_at = '2025-10-10 21:00:00'
WHERE id = 1;
```

### 2. Remove Profile Picture
```php
public function removeProfilePicture()
{
    $user = auth()->user();
    
    if ($user->profile_picture) {
        // Delete file from storage
        if (file_exists(public_path('storage/' . $user->profile_picture))) {
            unlink(public_path('storage/' . $user->profile_picture));
        }
        
        // Update database
        $user->update(['profile_picture' => null]);
    }
    
    return back()->with('success', 'Photo de profil supprimée avec succès!');
}
```

**What happens in the database:**
```sql
UPDATE users 
SET profile_picture = NULL,
    updated_at = '2025-10-10 21:05:00'
WHERE id = 1;
```

### 3. Update Settings
```php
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
```

**What happens in the database:**
```sql
UPDATE users 
SET settings = '{"items_per_page":25,"language":"fr","timezone":"Africa/Casablanca","email_notifications":true,"new_messages_notification":true,"new_products_notification":false}',
    updated_at = '2025-10-10 21:10:00'
WHERE id = 1;
```

### 4. Change Password
```php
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
```

**What happens in the database:**
```sql
UPDATE users 
SET password = '$2y$10$xyz...hashed...password...',
    updated_at = '2025-10-10 21:15:00'
WHERE id = 1;
```

---

## 🛣️ Routes

### Profile Picture Routes
```php
// routes/admin.php

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/remove-picture', [ProfileController::class, 'removeProfilePicture'])->name('profile.remove-picture');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::put('/settings', [ProfileController::class, 'updateSettings'])->name('settings.update');
});
```

---

## 📊 Database Queries Examples

### Check Profile Picture
```sql
SELECT id, name, email, profile_picture, settings 
FROM users 
WHERE is_admin = 1;
```

### Find Users with Profile Pictures
```sql
SELECT id, name, email, profile_picture 
FROM users 
WHERE profile_picture IS NOT NULL;
```

### Check Settings
```sql
SELECT id, name, 
       JSON_EXTRACT(settings, '$.language') as language,
       JSON_EXTRACT(settings, '$.items_per_page') as items_per_page
FROM users 
WHERE id = 1;
```

### Update Settings Directly (SQL)
```sql
UPDATE users 
SET settings = JSON_SET(
    COALESCE(settings, '{}'),
    '$.items_per_page', 50,
    '$.language', 'en'
)
WHERE id = 1;
```

---

## 🎨 View Integration

### Profile Picture Display
```blade
@if($admin->profile_picture)
    <img src="{{ $admin->profile_picture_url }}" 
         alt="{{ $admin->name }}" 
         class="w-32 h-32 rounded-full object-cover">
@else
    <div class="w-32 h-32 rounded-full bg-gradient flex items-center justify-center">
        {{ strtoupper(substr($admin->name, 0, 2)) }}
    </div>
@endif
```

### Settings Form Fields
```blade
<select name="items_per_page">
    <option value="10" {{ ($admin->settings['items_per_page'] ?? 10) == 10 ? 'selected' : '' }}>
        10 éléments
    </option>
    <option value="25" {{ ($admin->settings['items_per_page'] ?? 10) == 25 ? 'selected' : '' }}>
        25 éléments
    </option>
</select>

<input type="checkbox" 
       name="email_notifications" 
       value="1" 
       {{ ($admin->settings['email_notifications'] ?? true) ? 'checked' : '' }}>
```

---

## ✅ What's Stored in Database

### 1. Profile Information ✅
- ✅ Name → `users.name`
- ✅ Email → `users.email`
- ✅ Username → `users.username`
- ✅ Phone → `users.phone`
- ✅ Profile Picture Path → `users.profile_picture`
- ✅ Password (hashed) → `users.password`

### 2. Profile Picture ✅
- ✅ File Path → Stored in `users.profile_picture` column
- ✅ Physical File → Stored in `storage/app/public/profile_pictures/`
- ✅ Accessible via → `public/storage/profile_pictures/` (symlink)

### 3. Settings ✅
- ✅ Items per page → `settings.items_per_page`
- ✅ Language → `settings.language`
- ✅ Timezone → `settings.timezone`
- ✅ Email notifications → `settings.email_notifications`
- ✅ New messages notification → `settings.new_messages_notification`
- ✅ New products notification → `settings.new_products_notification`
- ✅ All stored as JSON in → `users.settings` column

### 4. Admin Management ✅
- ✅ Admin list → Retrieved from `users` table where `is_admin = 1`
- ✅ Create admin → INSERT into `users` table
- ✅ Update admin → UPDATE `users` table
- ✅ Delete admin → DELETE from `users` table

---

## 🔒 Security Features

### File Upload Security
- ✅ Validation: Only images (jpeg, jpg, png, gif)
- ✅ Size limit: Max 2MB
- ✅ Sanitization: Laravel handles file naming
- ✅ Storage: Files stored outside public root
- ✅ Access: Via symbolic link (controlled access)

### Database Security
- ✅ Password hashing with bcrypt
- ✅ SQL injection protection (Eloquent ORM)
- ✅ Mass assignment protection (`$fillable`)
- ✅ Unique email validation
- ✅ Current password verification before changes

---

## 📝 Testing Checklist

### Profile Picture
- [ ] Upload new profile picture
- [ ] Check file exists in `storage/app/public/profile_pictures/`
- [ ] Verify path stored in database (`SELECT profile_picture FROM users WHERE id = 1;`)
- [ ] View profile picture on profile page
- [ ] Upload new picture (should delete old one)
- [ ] Remove profile picture (file deleted + DB set to NULL)

### Settings
- [ ] Change items per page
- [ ] Check database: `SELECT JSON_EXTRACT(settings, '$.items_per_page') FROM users WHERE id = 1;`
- [ ] Toggle email notifications
- [ ] Change language
- [ ] Verify all settings persist after logout/login

### Database Verification
```sql
-- Check complete profile data
SELECT 
    id,
    name,
    email,
    username,
    phone,
    profile_picture,
    settings,
    is_admin,
    created_at,
    updated_at
FROM users 
WHERE id = 1;
```

---

## 🚀 Commands Reference

### View Current Data
```bash
# Connect to MySQL
php artisan tinker

# View admin data
User::find(1);

# View admin settings
User::find(1)->settings;

# View profile picture path
User::find(1)->profile_picture;

# View profile picture URL
User::find(1)->profile_picture_url;
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Storage Commands
```bash
# Create storage link (already done)
php artisan storage:link

# Check storage permissions
ls -la public/storage
```

---

## 📦 File Locations

### Controllers
- `app/Http/Controllers/Admin/ProfileController.php`
- `app/Http/Controllers/Admin/AdminManagementController.php`

### Models
- `app/Models/User.php` (updated with profile_picture & settings)

### Views
- `resources/views/admin/profile/index.blade.php` (with upload form)
- `resources/views/admin/profile/settings.blade.php` (with form fields)
- `resources/views/admin/admins/index.blade.php`
- `resources/views/admin/admins/create.blade.php`
- `resources/views/admin/admins/edit.blade.php`

### Migrations
- `database/migrations/2025_10_10_205930_add_profile_picture_and_settings_to_users_table.php`

### Routes
- `routes/admin.php` (all admin routes)

### Storage
- `storage/app/public/profile_pictures/` (uploaded images)
- `public/storage/` (symlink to storage/app/public/)

---

## 🎓 Key Points

### Everything is Saved to Database ✅
1. **Profile Info**: Name, email, username, phone → Directly in `users` table columns
2. **Profile Picture**: File path → `users.profile_picture` column, actual file → storage
3. **Settings**: All preferences → `users.settings` JSON column
4. **Passwords**: Hashed and stored → `users.password` column
5. **Admin Status**: Boolean flag → `users.is_admin` column

### Data Persistence ✅
- All data persists across sessions
- Survives server restarts
- Can be queried with SQL
- Backed up with database backups
- No temporary storage used

### Database Operations ✅
- **CREATE**: `$user->create([...])` → INSERT INTO users
- **READ**: `User::find($id)` → SELECT FROM users
- **UPDATE**: `$user->update([...])` → UPDATE users SET
- **DELETE**: `$user->delete()` → DELETE FROM users

---

## 📊 Summary Table

| Feature | Stored in DB | Column | Type | Example |
|---------|--------------|--------|------|---------|
| Name | ✅ Yes | `name` | varchar(255) | "Ahmed Bennani" |
| Email | ✅ Yes | `email` | varchar(255) | "admin@kamed.com" |
| Username | ✅ Yes | `username` | varchar(255) | "ahmed.ben" |
| Phone | ✅ Yes | `phone` | varchar(20) | "+212 612345678" |
| Profile Picture | ✅ Yes | `profile_picture` | varchar(255) | "profile_pictures/xyz.jpg" |
| Password | ✅ Yes | `password` | varchar(255) | "$2y$10$hashed..." |
| Admin Status | ✅ Yes | `is_admin` | boolean | 1 or 0 |
| Settings | ✅ Yes | `settings` | json | {"items_per_page":25,...} |
| Created Date | ✅ Yes | `created_at` | timestamp | "2025-10-10 20:00:00" |
| Updated Date | ✅ Yes | `updated_at` | timestamp | "2025-10-10 21:00:00" |

---

## ✨ Status: Complete!

**Everything is now connected to the MySQL database:**
- ✅ Profile information stored in SQL
- ✅ Profile pictures stored in filesystem, path in SQL
- ✅ Settings stored as JSON in SQL
- ✅ Password changes saved to SQL
- ✅ Admin management operations use SQL
- ✅ All data persists permanently
- ✅ No temporary or session-only storage

**You can verify everything with SQL queries!**

---

**Last Updated**: October 10, 2025
**Database**: MySQL
**Framework**: Laravel 12
**Storage**: Database + File System (for images)
