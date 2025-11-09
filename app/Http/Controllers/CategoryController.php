<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Halaman daftar kategori (Category Page)
    public function index()
    {
        // Ganti dengan digit terakhir NIM kamu
        $lastDigit = 3; // <== ubah sesuai NIM kamu kalau beda

        if ($lastDigit % 2 == 1) {
            // Jika ganjil → Data Science & Network Security
            $categories = Category::whereIn('name', [
                'Data Science',
                'Network Security'
            ])->get();
        } else {
            // Jika genap → Interactive Multimedia & Software Engineering
            $categories = Category::whereIn('name', [
                'Interactive Multimedia',
                'Software Engineering'
            ])->get();
        }

        return view('categories.index', compact('categories'));
    }

    // Halaman artikel per kategori (Category Detail Page)
    public function show($slug)
    {
        // Cari kategori berdasarkan slug (misal: data-science)
        $category = Category::where('slug', $slug)->firstOrFail();

        // Ambil semua artikel milik kategori itu
        $posts = Post::where('category_id', $category->id)
            ->with('writer')
            ->latest()
            ->paginate(6);

        // Pastikan view-nya sama kayak di route: resources/views/categories/show.blade.php
        return view('categories.show', compact('category', 'posts'));
    }
}
