<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StorePostRequest;

class PostController extends Controller
{

    public function index(): JsonResponse
    {
        $posts = Post::all();
        
        return response()->json([
            'success' => true,
            'data' => $posts,
            'total' => $posts->count()
        ], 200);
    }
    
    
   
    public function show($id): JsonResponse
    {
        $post = Post::find($id);
        
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post no encontrado'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $post
        ], 200);
    }

public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $post
        ], 201);
         }



}