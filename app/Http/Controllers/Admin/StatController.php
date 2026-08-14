<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/stats');
        $stats = json_decode($response->getContent(), true) ?: [];

        return view('admin.stats.index', compact('stats'));
    }

    public function create()
    {
        return view('admin.stats.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/stats', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.stats.index')->with('success', 'Stat created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/stats/{$id}");
        $stat = json_decode($response->getContent(), true);

        return view('admin.stats.edit', compact('stat'));
    }

    public function update(Request $request, $id)
    {
        $response = SubRequest::put("/api/stats/{$id}", $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.stats.index')->with('success', 'Stat updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/stats/{$id}");

        return redirect()->route('admin.stats.index')->with('success', 'Stat deleted.');
    }
}
