<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
{
    // Change ->get() to ->paginate(10)
    $posts = Post::where('is_published', true)->latest()->paginate(10);
 
    return view('posts.index', compact('posts'));
}
    public function show(Post $post)
    {

        if (!$post->is_published) {
            abort(404);
        }
        
        return view('posts.show', compact('post'));
    }
}