<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel terbaru
        $latest = Post::with('writer','category')
                        ->orderBy('post_date','desc')
                        ->take(3)
                        ->get();

        // Artikel populer berdasarkan views
        $popular = Post::orderBy('views','desc')->take(3)->get();

        return view('home', compact('latest','popular'));
    }
}
