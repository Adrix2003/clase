<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;

class PostSeeder extends Seeder
{
    
    public function run()
    {
      

        $users = User::all();

        Post::factory()->count(10)->create([
            'user_id' => function () use ($users) {
                return $users->random()->id;
            }
        ]);

        $this->command->info('10 posts creados exitosamente.');
         $this->command->info('Posts por usuario:');
        foreach ($users as $user) {
            $postCount = Post::where('user_id', $user->id)->count();
            if ($postCount > 0) {
                $this->command->info("  - {$user->name}: {$postCount} posts");
        }

     }
    } 
}