<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barangay;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create a demo Barangay
        $barangay = Barangay::firstOrCreate(
            ['name' => 'San Roque'],
            ['address' => 'Virac, Catanduanes, Philippines']
        );

        // Create the MDRRMO Administrator
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'MDRRMO Admin',
                'password' => 'Admin12345',
                'role' => 'admin',
                'barangay_id' => null,
            ]
        );

        // Create the Barangay Employee
        User::updateOrCreate(
            ['email' => 'barangay@example.com'],
            [
                'name' => 'Barangay Staff',
                'password' => 'Barangay12345',
                'role' => 'employee',
                'barangay_id' => $barangay->id,
            ]
        );
    }
}