<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Sarah Johnson (Operator / Admin from Dashboard mockup)
        User::updateOrCreate(['email' => 'sarah.johnson@cargotrace.test'], [
            'name' => 'Sarah Johnson',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        // Demo credentials — documented for presentation / recruiter demo
        User::updateOrCreate(['email' => 'admin@cargotrace.test'], [
            'name' => 'Ava Admin',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        User::updateOrCreate(['email' => 'operator@cargotrace.test'], [
            'name' => 'Oscar Operator',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        // Customer Accounts matching Dashboard UI mockup
        User::updateOrCreate(['email' => 'global.industries@example.com'], [
            'name' => 'Global Industries',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        User::updateOrCreate(['email' => 'tech.solutions@example.com'], [
            'name' => 'Tech Solutions',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        User::updateOrCreate(['email' => 'retail.hub@example.com'], [
            'name' => 'Retail Hub',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        User::updateOrCreate(['email' => 'alpha.mfg@example.com'], [
            'name' => 'Alpha Manufacturing',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        User::updateOrCreate(['email' => 'omega.retail@example.com'], [
            'name' => 'Omega Retail',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);
    }
}
