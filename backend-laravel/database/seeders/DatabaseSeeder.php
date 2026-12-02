<?php

namespace Database\Seeders;

use App\Models\User;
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
        $this->call(TransitDataSeeder::class);

        User::updateOrCreate(
            ['email' => 'demo.rider@urbanride.id'],
            [
                'name' => 'Demo Rider',
                'password' => Hash::make('urbanride123'),
                'wallet_balance' => 50000,
            ]
        );
    }
}
