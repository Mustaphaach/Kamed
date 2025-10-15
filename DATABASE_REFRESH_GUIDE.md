# 🔄 DATABASE REFRESH GUIDE - Reset Users

## 🎯 Quick Commands to Refresh Database

Use these commands to **reset your database** and start fresh with new user registrations.

---

## ⚡ QUICK METHOD (Recommended)

### **Option 1: Fresh Migration (Deletes ALL data)**

```powershell
# Stop the server first (Ctrl+C if running)

# Fresh migration - DELETES everything and recreates tables
php artisan migrate:fresh

# Optional: Add seed data if you have seeders
php artisan db:seed
```

**⚠️ WARNING:** This deletes ALL data (users, products, orders, etc.)

---

## 🛡️ SAFE METHOD (Keep some data)

### **Option 2: Delete Only Users**

```powershell
# Open Laravel Tinker
php artisan tinker

# Delete all users
\App\Models\User::truncate();

# Exit tinker
exit
```

**Note:** This only deletes users, keeps products and other data

---

## 📊 CHECK CURRENT USERS

### **See how many users exist:**

```powershell
php artisan tinker --execute="echo 'Total users: ' . \App\Models\User::count();"
```

### **List all users:**

```powershell
php artisan tinker --execute="\App\Models\User::all(['id', 'name', 'email'])->each(function(\$u) { echo \$u->id . ' - ' . \$u->name . ' - ' . \$u->email . PHP_EOL; });"
```

---

## 🆕 CREATE ADMIN USER

### **After fresh migration, create an admin:**

```powershell
php artisan tinker
```

Then paste this:

```php
\App\Models\User::create([
    'name' => 'Admin',
    'username' => 'admin',
    'email' => 'admin@kamed.com',
    'password' => bcrypt('admin123'),
    'is_admin' => true,
    'email_verified_at' => now(),
]);
```

Type `exit` to leave tinker.

**Admin Credentials:**
- Email: `admin@kamed.com`
- Password: `admin123`

---

## 🧪 STEP-BY-STEP REFRESH PROCESS

### **Complete Reset (Fresh Start):**

```powershell
# Step 1: Stop server (Ctrl+C)

# Step 2: Fresh migration (deletes all data)
php artisan migrate:fresh

# Step 3: Create admin user
php artisan tinker
```

In tinker, paste:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'username' => 'admin',
    'email' => 'admin@kamed.com',
    'password' => bcrypt('admin123'),
    'is_admin' => true,
    'email_verified_at' => now(),
]);
exit
```

```powershell
# Step 4: Restart server
php artisan serve
```

---

## 🎯 NOW YOU CAN:

### **Register New Users:**
1. Go to: `http://localhost:8000/register`
2. Fill the form with NEW information
3. Submit
4. ✅ User will be created

### **Login with Email:**
1. Go to: `http://localhost:8000/login`
2. Enter: **EMAIL** (not username)
3. Enter: Password
4. ✅ Should login successfully

---

## 🔧 LOGIN FIX APPLIED

I've fixed the login issue:

**Before:**
- Form asks for "email"
- Controller expects "username" ❌
- Mismatch causes error

**After:**
- Form asks for "email"
- Controller expects "email" ✅
- Works perfectly!

---

## 📝 COMMON COMMANDS

### **Clear Cache (if issues persist):**

```powershell
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### **Check Database Connection:**

```powershell
php artisan tinker --execute="echo 'Database: ' . config('database.default');"
```

### **Create Test User:**

```powershell
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Test User',
    'username' => 'testuser',
    'email' => 'test@example.com',
    'password' => bcrypt('password123'),
    'email_verified_at' => now(),
]);
exit
```

---

## 🚀 QUICK TEST

### **After refresh, test login:**

1. **Register new user:**
   ```
   http://localhost:8000/register
   
   Name: John Doe
   Username: johndoe
   Email: john@example.com
   Password: password123
   ```

2. **Login:**
   ```
   http://localhost:8000/login
   
   Email: john@example.com
   Password: password123
   ```

3. ✅ **Should work!**

---

## ⚠️ IMPORTANT NOTES

### **What Gets Deleted with `migrate:fresh`:**
- ❌ All users
- ❌ All products
- ❌ All orders
- ❌ All cart items
- ❌ All messages
- ❌ All categories
- ❌ Everything!

### **Alternative (Keep Products/Categories):**
If you want to keep products and categories but delete only users:

```powershell
php artisan tinker
```

```php
// Delete users only
\App\Models\User::truncate();

// Delete cart items (related to users)
\App\Models\CartItem::truncate();

// Delete orders (related to users)
\App\Models\Order::truncate();
\App\Models\OrderItem::truncate();

exit
```

---

## 🎉 DONE!

After running the commands:
- ✅ Database is fresh
- ✅ Ready for new registrations
- ✅ Login works with email
- ✅ Can create admin user
- ✅ Can register normal users

---

## 🆘 IF STILL HAVING ISSUES

1. **Clear browser cache** (Ctrl+Shift+Delete)
2. **Try incognito mode**
3. **Restart PHP server:**
   ```powershell
   # Stop with Ctrl+C
   php artisan serve
   ```
4. **Check database file exists:**
   ```powershell
   dir database\database.sqlite
   ```

---

**Last Updated:** October 12, 2025
