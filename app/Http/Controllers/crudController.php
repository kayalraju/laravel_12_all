<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class crudController extends Controller
{
    public function home()
    {
        // $user=[
        //     'name'=>'John Doe',
        //     'email'=>'john@example.com'
        // ];
        $users = [
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com'
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com'
            ]
        ];
        return view('home', compact('users'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }


    public function testimonials()
    {
        return view('testimonials');
    }



    //crud controller

    public function index()
    {
        // $posts = Post::all();
        // $comments = Comment::all();
        // return view('crud.index', [
        //     'posts' => $posts,
        //     'comments' => $comments
        // ]);

        // $posts = Post::all();
        // return view('crud.index', compact('posts'));
        $posts = Post::all();
        return view('crud.index',['posts'=>$posts]);
    }

    public function create()
    {
        return view('crud.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'required|file|mimes:jpg,png,pdf,docx|max:10240'
        ]);
        //  Post::create($request->all());
        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;

        if($request->hasFile('image')){
               //unlink(public_path('uploads/site_logo/'.$row->site_logo));
                $files = $request->file('image');
                $image = $files->getClientOriginalName();
                $name = time().'.'.$files->getClientOriginalExtension();
                $destinationPath = public_path('/uploads');
                $imagePath = $destinationPath. "/".  $name;
                $files->move($destinationPath, $name);
                $post->image=$name;
            }

        $post->save();
        if ($post) {
            return redirect()->route('posts.index')->with('success', 'Post created successfully');
        }
        //dd($request->all());
    }

    public function edit($id)
    {
        $post = Post::find($id);
        return view('crud.edit', compact('post'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'content' => 'required',
        "image" => "required|file|mimes:jpg,png,pdf,docx|max:10240"
    ]);
    
    $post = Post::find($id);
    $post->title = $request->title;
    $post->content = $request->content;

    if ($request->hasFile('image')) {
        // Check if the file exists before deleting it
        $existingImagePath = public_path('uploads/' . $post->image);
        if (is_file($existingImagePath)) {
            unlink($existingImagePath);  // Delete the existing image file
        }

        $file = $request->file('image');
        $image = $file->getClientOriginalName();
        $name = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/uploads');
        $imagePath = $destinationPath . "/" . $name;
        
        // Move the uploaded file
        $file->move($destinationPath, $name);

        // Update the image path in the database
        $post->image = $name;
    }

    $post->save();

    if ($post) {
        return redirect()->route('posts.index')->with('success', 'Post updated successfully');
    }
}

    public function destroy($id)
    {
        $post = Post::find($id);       
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully');
    }
}
