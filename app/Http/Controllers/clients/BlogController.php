<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\clients\Blog;
use App\Models\clients\BlogComment;
use App\Models\clients\Tours;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Tin tức';
        $blogs = Blog::where('status',1)->orderBy('blog_id','DESC')->paginate(8);
        
        return view('clients.blog',compact('title','blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug',$slug)->firstOrFail();
        $title = $blog->title;
        // recent blog 3 bài gần nhất (trừ chính nó)
        $recent = Blog::where('status',1)
                    ->where('blog_id','<>',$blog->blog_id)
                    ->orderBy('blog_id','DESC')
                    ->limit(4)->get();
        $comments = BlogComment::where('blog_id',$blog->blog_id)
            ->where('status',1)
            ->orderBy('comment_id','DESC')
            ->get();
        return view('clients.blog-single',compact('title','blog','recent','comments'));
    }

    public function storeComment(Request $request)
    {
        $request->validate([
            'blog_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'content' => 'required'
        ]);

        BlogComment::create([
            'blog_id' => $request->blog_id,
            'name'    => $request->name,
            'email'   => $request->email,
            'content' => $request->content,
            'status'  => 1     
        ]);

        return back()->with('success','Comment thành công!');
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
