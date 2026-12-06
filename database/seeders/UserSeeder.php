<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@craftedforyou.test'],
            [
                'name' => 'Store Admin',
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => User::ROLE_ADMIN,
                'phone' => '9800000001',
                'province' => 'Bagmati',
                'city' => 'Lalitpur',
            ]
        );

        $customers = [
            ['Aarav Karki', 'aarav@example.com', '9801234567', 'Bagmati', 'Lalitpur'],
            ['Samiksha Adhikari', 'samiksha@example.com', '9812345678', 'Gandaki', 'Pokhara'],
            ['Nischal Basnet', 'nishchal@example.com', '9823456789', 'Lumbini', 'Butwal'],
            ['Pratiksha Rai', 'pratiksha@example.com', '9834567890', 'Koshi', 'Biratnagar'],
            ['Bipul Tamang', 'bipul@example.com', '9845678901', 'Karnali', 'Birendranagar'],
        ];

        foreach ($customers as [$name, $email, $phone, $province, $city]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password',
                    'email_verified_at' => now(),
                    'role' => User::ROLE_CUSTOMER,
                    'phone' => $phone,
                    'province' => $province,
                    'city' => $city,
                ]
            );
        }
    }
}
