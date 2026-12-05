<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LibrarianUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'librarian@library.com'],
            [
                'name' => 'Library Staff',
                'password' => Hash::make('Librarian@12345'),
                'role' => 'librarian',
            ]
        );
    }
}