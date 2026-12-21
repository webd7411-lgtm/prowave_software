<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Find the existing admin by email, username, or employee id. Live may
        // already have a user with username "admin" under a different email.
        $admin = User::where('email', 'admin@prowave.com')->first()
            ?? User::where('username', 'admin')->first()
            ?? User::where('employee_id', 'EMP-0001')->first();

        // Keep tests compatible while setting the requested live password.
        $password = app()->environment('testing') ? 'password' : 'Prowave@2026';

        $email = 'admin@prowave.com';
        $username = 'admin';
        $employeeId = 'EMP-0001';

        if ($admin) {
            // Avoid unique-constraint errors if another user already owns one
            // of the target identifiers.
            if (User::where('username', $username)->where('id', '!=', $admin->id)->exists()) {
                $username = $admin->username;
            }
            if (User::where('employee_id', $employeeId)->where('id', '!=', $admin->id)->exists()) {
                $employeeId = $admin->employee_id;
            }
            if (User::where('email', $email)->where('id', '!=', $admin->id)->exists()) {
                $email = $admin->email;
            }

            $admin->fill([
                'name' => 'Prowave Administrator',
                'email' => $email,
                'username' => $username,
                'employee_id' => $employeeId,
                'password' => Hash::make($password),
                'job_title' => 'System Administrator',
                'designation' => 'Chief Technology Officer',
                'department_label' => 'Information Technology',
                'department_id' => Department::where('code', 'IT')->value('id'),
                'is_active' => true,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
                'joining_date' => now()->subYears(2),
            ])->save();
        } else {
            $admin = User::create([
                'name' => 'Prowave Administrator',
                'email' => $email,
                'username' => $username,
                'employee_id' => $employeeId,
                'password' => Hash::make($password),
                'job_title' => 'System Administrator',
                'designation' => 'Chief Technology Officer',
                'department_label' => 'Information Technology',
                'department_id' => Department::where('code', 'IT')->value('id'),
                'is_active' => true,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
                'joining_date' => now()->subYears(2),
            ]);
        }

        $admin->assignRole('Super Admin');
    }
}
