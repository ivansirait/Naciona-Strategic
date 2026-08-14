<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/services');
        $services = json_decode($response->getContent(), true) ?: [];

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/services', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.services.index')->with('success', 'Service created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/services/{$id}");
        $service = json_decode($response->getContent(), true);

        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $response = SubRequest::put("/api/services/{$id}", $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/services/{$id}");

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }
}
