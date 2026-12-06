<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed only the single main administrator account.
     */
    public function run(): void
    {
        User::where('role', 'admin')
            ->where('name', '!=', 'mastervian')
            ->delete();

        User::updateOrCreate(
            ['email' => 'mastervian@evoters.test'],
            [
                'name' => 'mastervian',
                'password' => Hash::make('pisangcoklat'),
                'role' => 'admin',
                'event_id' => null,
            ]
        );
    }
}
