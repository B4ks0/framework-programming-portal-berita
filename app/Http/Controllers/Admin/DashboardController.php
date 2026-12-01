<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta ringkasan data.
     */
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'published' => Post::published()->count(),
            'featured' => Post::where('is_featured', true)->count(),
            'categories' => Category::count(),
        ];

        $latestPosts = Post::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestPosts'));
    }
}
