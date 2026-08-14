<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PortfolioController extends Controller
{
    #[OA\Get(
        path: '/portfolios',
        tags: ['Portfolios'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of portfolio projects',
            ),
        ],
    )]
    public function index()
    {
        return Portfolio::orderBy('sort_order')->get();
    }

    #[OA\Get(
        path: '/portfolios/{portfolio}',
        tags: ['Portfolios'],
        parameters: [
            new OA\Parameter(
                name: 'portfolio',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single portfolio project',
            ),
            new OA\Response(
                response: 404,
                description: 'Portfolio not found',
            ),
        ],
    )]
    public function show(Portfolio $portfolio)
    {
        return $portfolio;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:portfolios,slug',
            'category'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        $portfolio = Portfolio::create($validated);

        return response()->json($portfolio, 201);
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'slug'        => 'sometimes|string|max:255|unique:portfolios,slug,' . $portfolio->id,
            'category'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        $portfolio->update($validated);

        return response()->json($portfolio);
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();

        return response()->json(null, 204);
    }
}
