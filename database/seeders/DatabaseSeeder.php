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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \DB::table('tips')->insertOrIgnore([
            ['category' => 'motivation', 'content' => 'Small steps every day beat occasional marathons.', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'planning', 'content' => 'Plan 3 priorities, not 30 tasks.', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'focus', 'content' => 'Use 25/5 Pomodoro cycles for deep work.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
