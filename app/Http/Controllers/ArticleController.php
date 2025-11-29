<?php

namespace App\Http\Controllers;

use App\Jobs\LogNewArticle;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

    public function index()
        {
            return view('articles');
        }

        public function view()
        {
            return view('article');
        }

    public function store(Request $request)
    {

            $request->validate([
                'title' => 'required|string|max:250',
            ]);

            $article = new Article();
            $article->title = $request->input('title');
            $article->content = $request->input('content');
            $article->author = $request->input('author');
            $article->category_id = $request->input('category_id');
            $article->save();

            LogNewArticle::dispatch($article);


        }

}
