<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BlogController extends Controller
{
    #[OA\Get(
        path: '/blogs',
        tags: ['Blogs'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of blog posts',
            ),
        ],
    )]
    public function index()
    {
        return Blog::orderBy('published_at', 'desc')->get();
    }

    #[OA\Get(
        path: '/blogs/{blog}',
        tags: ['Blogs'],
        parameters: [
            new OA\Parameter(
                name: 'blog',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single blog post',
            ),
            new OA\Response(
                response: 404,
                description: 'Blog not found',
            ),
        ],
    )]
    public function show(Blog $blog)
    {
        return $blog;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|max:255|unique:blogs,slug',
            'tag'          => 'nullable|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'image'        => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'sort_order'   => 'nullable|integer',
        ]);

        $blog = Blog::create($validated);

        return response()->json($blog, 201);
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title'        => 'sometimes|string|max:255',
            'slug'         => 'sometimes|string|max:255|unique:blogs,slug,' . $blog->id,
            'tag'          => 'nullable|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'image'        => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'sort_order'   => 'nullable|integer',
        ]);

        $blog->update($validated);

        return response()->json($blog);
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return response()->json(null, 204);
    }
}
