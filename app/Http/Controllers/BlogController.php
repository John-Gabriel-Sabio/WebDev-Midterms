<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Blog;

class BlogController extends Controller
{
    // Display users and blogs
    public function index()
    {
        // Get all users and count their published blogs
        $users = Users::withCount('blogs')->get();

        // Get all blogs together with their authors
        $blogs = Blog::with('user')->get();

        return view('blogs', compact('users', 'blogs'));
    }

    // Save a new user
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email',
            'status' => 'required|in:active,inactive',
        ]);

        Users::create($validated);

        return redirect()->route('blog.index')
            ->with('success', 'User created successfully!');
    }

    // Save a new blog
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ]);

        Blog::create($validated);

        return redirect()->route('blog.index')
            ->with('success', 'Blog created successfully!');
    }
}
