<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function show($slug)
    {
        $post = Post::with('writer','category')->where('slug',$slug)->firstOrFail();
        
        // Tambah views ketika artikel dibuka
        $post->increment('views');

        return view('posts.show', compact('post'));
    }

    // Challenge nilai tambah (Pagination)
    public function popular()
    {
        $posts = Post::orderBy('views','desc')->paginate(3);
        return view('posts.popular', compact('posts'));
    }
}
