<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\OwnerData;
use Illuminate\Database\Seeder;
use App\Models\User; // 👈 مهم جدًا

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users with different roles
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin1@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);
        User::factory()->create([
            'name' => 'Seller User',
            'email' => 'seller@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_SELLER,
        ]);
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_USER,
        ]);
        User::factory()->create([
            'name' => 'Owner User',
            'email' => 'owner@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_OWNER,
        ]);


        // Create 3 users with different roles
        // User::factory()->create([
        //     'name' => 'Admin User',
        //     'email' => 'admin1@example.com',
        //     'password' => bcrypt('password'),
        //     'role' => '0', // Assuming 1 is the role for admin users
        // ]);
        // User::factory()->create([
        //     'name' => 'Regular User',
        //     'email' => 'Seller@example.com',
        //     'password' => bcrypt('password'),
        //     'role' => '1',
        // ]);
        // User::factory()->create([
        //     'name' => 'Guest User',
        //     'email' => 'User@example.com',
        //     'password' => bcrypt('password'),
        //     'role' => '2', // Assuming 2 is the role for guest users
        // ]);
        // $ownerUser = User::factory()->create([
        //     'name' => 'Yousef',
        //     'email' => 'Ye@example.com',
        //     'password' => bcrypt('password'),
        //     'role' => '-1', // Assuming -1 is owner role
        // ]);

        // // Create corresponding Owner record
        // OwnerData::factory()->create([
        //     'user_id' => $ownerUser->id,
        //     'name' => $ownerUser->name, // ممكن تستخدم نفس الاسم أو حاجة تانية
        //     'email' => $ownerUser->email,
        //     'facebook' => 'https://facebook.com/' . $ownerUser->name,
        //     'instagram' => 'https://instagram.com/' . $ownerUser->name,
        //     'linkedin' => 'https://linkedin.com/in/' . $ownerUser->name,
        //     'note' => 'This is a note for ' . $ownerUser->name,
        //     'image' => 'assets/img/avaters/avatar1.jpg', // Placeholder image

        //     // بيانات تانية ممكن تحطها هنا
        // ]);
        // Assuming 2 is the role for regular users


        Category::factory()->create([
            'name' => 'Clothes',
            'description' => 'This is a Clothes description',
            'image' => null, // Placeholder image
        ]);


    }
}
