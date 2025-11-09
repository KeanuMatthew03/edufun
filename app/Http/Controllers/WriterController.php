<?php

namespace App\Http\Controllers;

use App\Models\Writer;

class WriterController extends Controller
{
    /**
     * Menampilkan semua writer
     */
    public function index()
    {
        // Ambil semua penulis
        $writers = Writer::withCount('posts')->get();

        return view('writers.index', compact('writers'));
    }

    /**
     * Menampilkan detail satu writer + semua postingannya
     */
    public function show($id)
    {
        $writer = Writer::with('posts.category')->findOrFail($id);
        $posts = $writer->posts()->with('category')->latest()->paginate(6);

        return view('writers.show', compact('writer', 'posts'));
    }
}
