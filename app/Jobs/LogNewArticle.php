<?php

namespace App\Jobs;

use App\Models\Article;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
 

class LogNewArticle implements ShouldQueue
{
    use Queueable;
    protected $article;

    /**
     * Create a new job instance.
     */
    public function __construct(Article $article )
    {
        $this->article = $article;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info ('New article created', [
            'article_id' => $this->article->id, 
            'title' => $this->article->title,
            'author' =>$this->article->author,

        ]);
    }
}
