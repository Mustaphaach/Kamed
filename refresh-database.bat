@echo off
echo ====================================
echo  DATABASE REFRESH - KAMED
echo ====================================
echo.
echo WARNING: This will DELETE all data!
echo.
pause

echo.
echo [1/4] Fresh Migration (Deleting all data)...
php artisan migrate:fresh

echo.
echo [2/4] Creating Admin User...
php artisan tinker --execute="App\Models\User::create(['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@kamed.com', 'password' => bcrypt('admin123'), 'is_admin' => true, 'email_verified_at' => now()]);"

echo.
echo [3/4] Clearing Cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo [4/4] Done!
echo.
echo ====================================
echo  DATABASE REFRESHED SUCCESSFULLY!
echo ====================================
echo.
echo Admin Credentials:
echo Email: admin@kamed.com
echo Password: admin123
echo.
echo You can now:
echo 1. Register new users at: http://localhost:8000/register
echo 2. Login with email (not username)
echo.
echo Starting server...
php artisan serve
