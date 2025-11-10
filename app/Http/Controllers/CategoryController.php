<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('posts')->get();
        return view('categories.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = Category::with(['posts' => function ($q) {
            $q->latest()->paginate(5);
        }])->where('slug', $slug)->firstOrFail();

        $posts = $category->posts;

        $categories = Category::withCount('posts')->get();

        return view('categories.show', compact('category', 'posts', 'categories'));
    }
}
            
 