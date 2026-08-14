<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/blogs');
        $blogs = json_decode($response->getContent(), true) ?: [];

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/blogs', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/blogs/{$id}");
        $blog = json_decode($response->getContent(), true);

        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('_token', '_method');

        $response = SubRequest::put("/api/blogs/{$id}", $data);

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/blogs/{$id}");

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted.');
    }
}
