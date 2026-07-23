<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministratorSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator Sekolah',
            'email' => 'administrator@smktaruna.com',
            'password' => Hash::make('Adminsmktaruna'),
            'role' => 'administrator',
        ]);
    }
}
