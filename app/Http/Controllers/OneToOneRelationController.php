<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\Blog;

class OneToOneRelationController extends Controller
{
    public function createAuthor()
    {
        return view('onetoone.author');
    }

    public function storeAuthor(Request $request)
    {
        // Validate and store the author data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);         
        $author = Author::create($validatedData);
        return redirect()->route('blog')->with('success', 'Author: Firstname Lastname successfully');
    
    }

    public function createBlog()
    {
        $All_authors = Author::all();
        return view('onetoone.blog', compact('All_authors') );
    }

   public function storeBlog(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
        'content' => 'required|string',
    ]);

    // Create a new blog post
    $blog = Blog::create([
        'title' => $validatedData['title'],
        'content' => $validatedData['content'],
        'author_id' => $validatedData['author_id'],
    ]);

    // Debug (optional)
    // dd($blog);

    return redirect()->route('blog.list')->with('success', 'Blog created successfully');
}

    public function authorBlogList()
    {
        $authors_with_blogs = Author::with('blog')->get();
        $blogs_with_authors = Blog::with('author')->get();
        
        return view('onetoone.listblog', compact('authors_with_blogs', 'blogs_with_authors'));
    }

    public function authorBlog($id)
    {
        // $author = Author::find($id);
        // //dd($author->blog);
        // //author name
        // $author_name = $author->name;
        // //dd($author_name);
        // //blog title
        // $blog_title = $author->blog->title;
        // dd($blog_title);
        // //blog content
        // $blog_content = $author->blog->content;
        // //

        $blog = Blog::find($id);
        // $author_name = $blog->author->name;
        // dd($author_name);
         $blog_title = $blog->title;
         dd($blog_title);
        // $blog_content = $blog->content;
        
    }
}
