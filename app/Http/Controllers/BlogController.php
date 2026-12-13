<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('user')->latest()->get();
        return view('blogs', compact('blogs'));
    }

    public function create()
    {
        $users = User::all();
        return view('create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'title'       => 'required',
            'description' => 'required',
            'body'        => 'required',
        ]);

        DB::table('blogs')->insert([
            'user_id'     => $request->user_id,
            'title'       => $request->title,
            'description' => $request->description,
            'body'        => $request->body,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect('blog/index')->with('success', 'Blog saved');
    }
}
