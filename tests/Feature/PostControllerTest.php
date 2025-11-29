<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;


class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_successful_response()
    {
        Post::factory()->count(3)->create();

        $response = $this->get('/posts');

        $response->assertStatus(200);
    }

    public function test_index_returns_correct_number_of_posts()
    {
        Post::truncate();

        Post::factory()->count(5)->create();

        $response = $this->get('/posts');

        $response->assertJsonCount(5, 'data');
    }

    public function test_index_has_correct_json_structure()
{
    Post::truncate(); 

    Post::factory()->count(1)->create();

    $response = $this->get('/posts');

        $response->assertJsonStructure([
        'data' => [
            '*' => [
                'id',
                'title',
                'content',
                'created_at',
                'updated_at'
            ]
        ]
    ]);
    

 }


public function test_store_fails_with_invalid_data()
{
    $response = $this->postJson('/posts', [
        'title' => '', 
        'content' => '', 
    ]);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['title', 'content']);
}

public function test_store_succeeds_with_valid_data()
{
        $user = User::factory()->create();

    $validData = [
        'title' => 'Título de prueba',
        'content' => 'Contenido de prueba',
         'user_id' => $user->id,

    ];

    $response = $this->postJson('/posts', $validData);

    $response->assertStatus(201)
             ->assertJsonFragment([
                 'title' => 'Título de prueba',
                 'content' => 'Contenido de prueba',
             ]);
}

}
  