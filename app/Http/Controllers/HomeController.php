<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Post;
use App\Models\CategoryBlog;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Mengambil Banner untuk Slider
        // Ini codingan kamu (SUDAH BENAR & LEBIH BAGUS).
        // Pastikan tabel 'banners' punya kolom 'is_active' dan 'order_index' ya.
        $banners = Banner::where('is_active', true)
                        ->orderBy('order_index', 'asc')
                        ->get();

        // 2. Mengambil Postingan Terbaru (Limit 6)
        $posts = Post::where('is_published', true)
                     ->latest()
                     ->take(6)
                     ->get();
        
        // 3. Mengambil Kategori untuk Sidebar/Menu
        $categories = CategoryBlog::all();

        // Kirim semua data ke view 'home'
        return view('home', compact('banners', 'posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
                    ->where('is_published', true)
                    ->firstOrFail();
                    
        return view('post', compact('post'));
    }

    public function category($slug)
    {
        $category = CategoryBlog::where('slug', $slug)->firstOrFail();
        
        $posts = Post::where('category_blog_id', $category->id)
                     ->where('is_published', true)
                     ->latest()
                     ->get();

        return view('category', compact('category', 'posts'));
    }
}