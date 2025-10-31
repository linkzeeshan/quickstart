<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create a default user if none exists
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        // Create sample tasks
        Task::factory()->count(5)->pending()->create(['user_id' => $user->id]);
        Task::factory()->count(3)->inProgress()->create(['user_id' => $user->id]);
        Task::factory()->count(7)->completed()->create(['user_id' => $user->id]);
        
        // Create some high priority tasks
        Task::factory()->count(2)->highPriority()->pending()->create(['user_id' => $user->id]);
    }
}
