<?php

namespace Tests\Unit;

use Tests\TestCase;

class ArticleRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }


    public function test_article_request_store(): void
    {
        $response = $this->postJson("/article/store",[
            "token" =>"sample_token",


        ]);

        $response->assertStatus(422);
    }

    
    public function test_article_request_store_title(): void
    {
        $response = $this->postJson("/article/store",[
            "token" =>"sample_token",
            'title'=> 1212,

        ]);

        dd($response->json());
    }

}
