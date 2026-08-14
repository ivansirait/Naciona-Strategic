<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class StatController extends Controller
{
    #[OA\Get(
        path: '/stats',
        tags: ['Stats'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of stats',
            ),
        ],
    )]
    public function index()
    {
        $query = Stat::orderBy('sort_order');

        if ($group = request('group')) {
            $query->where('group', $group);
        }

        return $query->get();
    }

    #[OA\Get(
        path: '/stats/{stat}',
        tags: ['Stats'],
        parameters: [
            new OA\Parameter(
                name: 'stat',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single stat',
            ),
            new OA\Response(
                response: 404,
                description: 'Stat not found',
            ),
        ],
    )]
    public function show(Stat $stat)
    {
        return $stat;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label'      => 'required|string|max:255',
            'value'      => 'required|string|max:255',
            'group'      => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $stat = Stat::create($validated);

        return response()->json($stat, 201);
    }

    public function update(Request $request, Stat $stat)
    {
        $validated = $request->validate([
            'label'      => 'sometimes|string|max:255',
            'value'      => 'sometimes|string|max:255',
            'group'      => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $stat->update($validated);

        return response()->json($stat);
    }

    public function destroy(Stat $stat)
    {
        $stat->delete();

        return response()->json(null, 204);
    }
}
