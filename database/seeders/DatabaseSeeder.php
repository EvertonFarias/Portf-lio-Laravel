<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Everton',
            'email' => 'evertondefarias115@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('adminPortfolio!'),
        ]);
        
        $this->call([
            SkillsTableSeeder::class,
            ProjectsTableSeeder::class,
        ]);
    }
}
