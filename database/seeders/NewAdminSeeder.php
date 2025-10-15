<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class NewAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create new admin user
        $admin = User::create([
            'name' => 'Admin KAMED',
            'username' => 'admin_kamed',
            'email' => 'admin@kamed.ma',
            'password' => Hash::make('Admin@2025!'),
            'is_admin' => true,
        ]);

        echo "\n";
        echo "✅ ========================================\n";
        echo "✅ NEW ADMIN ACCOUNT CREATED SUCCESSFULLY!\n";
        echo "✅ ========================================\n";
        echo "\n";
        echo "📧 Email:    admin@kamed.ma\n";
        echo "🔑 Password: Admin@2025!\n";
        echo "👤 Name:     Admin KAMED\n";
        echo "🆔 Username: admin_kamed\n";
        echo "\n";
        echo "🌐 LOGIN URL: http://localhost:8000/admin/login\n";
        echo "\n";
        echo "⚠️  IMPORTANT: Change this password after first login!\n";
        echo "\n";
        echo "✅ ========================================\n";
        echo "\n";
    }
}
