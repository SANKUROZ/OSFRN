<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

    $admin = User::firstOrNew(['email' => 'KawakazeM4wifu@example.xyz']);
    $admin->setName('Kawakaze');
    $admin->setPassword(bcrypt('Password12345'));
    $admin->setBalance(5000);
    $admin->setRole('admin');
    $admin->save();
    }
}
