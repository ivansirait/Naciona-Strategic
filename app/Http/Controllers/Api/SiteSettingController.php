<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SiteSettingController extends Controller
{
    #[OA\Get(
        path: '/site-settings',
        tags: ['Site Settings'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'All site settings as key-value pairs',
            ),
        ],
    )]
    public function index()
    {
        return SiteSetting::pluck('value', 'key');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'settings'              => 'required|array',
            'settings.*.key'        => 'required|string|max:255',
            'settings.*.value'      => 'present',
        ]);

        foreach ($data['settings'] as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value']]
            );
        }

        return response()->json($this->index());
    }
}
