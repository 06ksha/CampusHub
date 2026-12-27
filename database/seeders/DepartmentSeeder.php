<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'RTE Department',
                'email' => 'rte@campushub.edu.np',
                'password' => 'RTE@2026Hub',
                'department' => 'RTE',
            ],
            [
                'name' => 'Resources Department',
                'email' => 'resources@campushub.edu.np',
                'password' => 'Res@2026Hub',
                'department' => 'Resources',
            ],
            [
                'name' => 'Canteen Department',
                'email' => 'canteen@campushub.edu.np',
                'password' => 'Can@2026Hub',
                'department' => 'Canteen',
            ],
            [
                'name' => 'PAT Department',
                'email' => 'pat@campushub.edu.np',
                'password' => 'PAT@2026Hub',
                'department' => 'PAT',
            ],
            [
                'name' => 'SSD Department',
                'email' => 'ssd@campushub.edu.np',
                'password' => 'SSD@2026Hub',
                'department' => 'SSD',
            ],
        ];

        foreach ($departments as $department) {
            User::updateOrCreate(
                ['email' => $department['email']],
                [
                    'name' => $department['name'],
                    'password' => $department['password'],
                    'role' => 'department',
                    'department' => $department['department'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
