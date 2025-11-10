<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->take(5)->get();
        $categories = Category::all();
        $tags = Tag::all();
        $latestPosts = Post::latest()->take(1)->get();
        
        $featuredPosts = Post::latest()->take(4)->skip(1)->get();

        $otherPosts = Post::latest()->offset(5)->paginate(6);

        return view('home', compact('posts', 'categories', 'tags', 'latestPosts', 'featuredPosts', 'otherPosts'));

      }
}