<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ServiceController extends Controller
{
    #[OA\Get(
        path: '/services',
        tags: ['Services'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of services with their items',
            ),
        ],
    )]
    public function index()
    {
        return Service::with('items')->orderBy('sort_order')->get();
    }

    #[OA\Get(
        path: '/services/{service}',
        tags: ['Services'],
        parameters: [
            new OA\Parameter(
                name: 'service',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single service with items',
            ),
            new OA\Response(
                response: 404,
                description: 'Service not found',
            ),
        ],
    )]
    public function show(Service $service)
    {
        return $service->load('items');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'slug'       => 'required|string|max:255|unique:services,slug',
            'description'=> 'nullable|string',
            'icon'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $service = Service::create($validated);

        return response()->json($service, 201);
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title'      => 'sometimes|string|max:255',
            'slug'       => 'sometimes|string|max:255|unique:services,slug,' . $service->id,
            'description'=> 'nullable|string',
            'icon'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $service->update($validated);

        return response()->json($service);
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return response()->json(null, 204);
    }
}
