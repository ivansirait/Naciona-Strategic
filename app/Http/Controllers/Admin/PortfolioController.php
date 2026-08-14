<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/portfolios');
        $portfolios = json_decode($response->getContent(), true) ?: [];

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/portfolios', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/portfolios/{$id}");
        $portfolio = json_decode($response->getContent(), true);

        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('_token', '_method');

        $response = SubRequest::put("/api/portfolios/{$id}", $data);

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/portfolios/{$id}");

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio deleted.');
    }
}
