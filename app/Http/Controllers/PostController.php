<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

class PostController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ]);
        return "success";
    }

    public function index()
    {
        $posts = Post::all();
        return view('posts.index', ['posts' => $posts]);
        // return Post::all();
    }

    public function show($id)
    {
        $post = Post::find($id);
        return $post;
    }

    public function edit($id)
    {
        $post = Post::find($id);
        return view('posts.edit', ['singlePost' => $post]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        $post->update([
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ]);

        return "update successful";
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        $post->delete();

        return "Post with id " . $post->id . " deleted";
    }
}