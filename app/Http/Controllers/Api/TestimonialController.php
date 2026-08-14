<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TestimonialController extends Controller
{
    #[OA\Get(
        path: '/testimonials',
        tags: ['Testimonials'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of client testimonials',
            ),
        ],
    )]
    public function index()
    {
        return Testimonial::orderBy('sort_order')->get();
    }

    #[OA\Get(
        path: '/testimonials/{testimonial}',
        tags: ['Testimonials'],
        parameters: [
            new OA\Parameter(
                name: 'testimonial',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single testimonial',
            ),
            new OA\Response(
                response: 404,
                description: 'Testimonial not found',
            ),
        ],
    )]
    public function show(Testimonial $testimonial)
    {
        return $testimonial;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name'     => 'required|string|max:255',
            'client_title'    => 'nullable|string|max:255',
            'client_company'  => 'nullable|string|max:255',
            'avatar_initials' => 'nullable|string|max:10',
            'rating'          => 'nullable|integer|min:1|max:5',
            'quote'           => 'required|string',
            'sort_order'      => 'nullable|integer',
        ]);

        $testimonial = Testimonial::create($validated);

        return response()->json($testimonial, 201);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name'     => 'sometimes|string|max:255',
            'client_title'    => 'nullable|string|max:255',
            'client_company'  => 'nullable|string|max:255',
            'avatar_initials' => 'nullable|string|max:10',
            'rating'          => 'nullable|integer|min:1|max:5',
            'quote'           => 'sometimes|string',
            'sort_order'      => 'nullable|integer',
        ]);

        $testimonial->update($validated);

        return response()->json($testimonial);
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return response()->json(null, 204);
    }
}
