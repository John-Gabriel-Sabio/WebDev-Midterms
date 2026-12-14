<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $users = Users::withCount('blogs')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($request->statuses, function ($query, $statuses) {
                $query->where('statuses', $statuses);
            })
            ->get();

        $blogs = Blog::with('user')
            ->when($request->w, function ($query, $w) {
                $query->where(function ($query) use ($w) {
                    $query->where('title', 'like', "%{$w}%")
                          ->orWhere('description', 'like', "%{$w}%");
                });
            })
            ->get();

        return view('blogs', compact('users', 'blogs'));
    }

    // Save a new user
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email',
            'statuses' => 'required|in:active,inactive',
        ]);

        Users::create($validated + ['password' => bcrypt('password')]);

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

    public function updateUser(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email,' . $id,
            'statuses' => 'required|in:active,inactive',
        ]);

        $users = Users::findOrFail($id);

        $users->update($validated);

        return redirect()->route('blog.index')
            ->with('success', 'User updated successfully!');
    }

    public function editUser($id)
    {
        $users = Users::findOrFail($id);

        return view('usersedits', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:100',
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ]);

        $blogs = Blog::findOrFail($id);

        $blogs->update($validated);

        return redirect()->route('blog.index')
            ->with('success', 'Blog updated successfully!');
    }

    public function blogEdit($id)
    {
        $blogs = Blog::findOrFail($id);
        $users = Users::all();

        return view('blogsedit', compact('blogs', 'users'));
    }

    public function blogsShow($id)
    {
        $blogs = Blog::findOrFail($id);

        return view('blogshow', compact('blogs'));
    }

    // Move a blog to Trash
    public function destroy($id)
    {
        Blog::findOrFail($id)->delete();

        return redirect()->route('blog.index')
            ->with('success', 'Blog moved to Trash');
    }

    // Move a user to Trash
    public function destroyUser($id)
    {
        Users::findOrFail($id)->delete();

        return redirect()->route('blog.index')
            ->with('success', 'User moved to Trash');
    }
}