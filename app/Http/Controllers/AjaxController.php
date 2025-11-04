<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ajax;

class AjaxController extends Controller
{
    public function index()
    {
        return view('ajax.index');
    }

    // Fetch all posts
    public function fetchData()
    {
        $posts = Ajax::all();
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Create a new Ajax model instance and save to the database
        $ajax = Ajax::create($validatedData);

        // Return a JSON response
        return response()->json([
            'message' => 'Data saved successfully!',
            'data' => $ajax,
        ]);
    }

    // Get post for editing
    public function edit($id)
    {
        $post = Ajax::findOrFail($id);
        return response()->json($post);
    }

    // Update a post
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post = Ajax::findOrFail($id);
        $post->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully!',
            'post' => $post,
        ]);
    }

    // Delete a post
    public function destroy($id)
    {
        $post = Ajax::findOrFail($id);
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully!',
        ]);
    }
}
