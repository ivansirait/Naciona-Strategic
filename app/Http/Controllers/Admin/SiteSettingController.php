<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/site-settings');
        $settings = json_decode($response->getContent(), true) ?: [];

        return view('admin.site-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = $request->input('settings', []);

        $formatted = ['settings' => []];
        foreach ($settings as $key => $value) {
            $formatted['settings'][] = ['key' => $key, 'value' => $value];
        }

        $response = SubRequest::put('/api/site-settings', $formatted);

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.site-settings.index')->with('success', 'Settings updated.');
    }
}
