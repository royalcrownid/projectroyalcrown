<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SettingWebsite;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@royalcrown.com',
            'password' => Hash::make('password'),
            'level' => 'Admin',
            'status' => 'Active',
        ]);

        // Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@royalcrown.com',
            'password' => Hash::make('password'),
            'level' => 'Staff',
            'status' => 'Active',
        ]);

        // Setting Website
        SettingWebsite::create([
            'site_name' => 'Royal Crown',
            'email' => 'info@royalcrown.com',
            'contact' => '081234567890',
            'location' => 'Jakarta, Indonesia',
            'social_media' => [
                'facebook' => 'https://facebook.com/royalcrown',
                'instagram' => 'https://instagram.com/royalcrown',
            ],
        ]);
    }
}
