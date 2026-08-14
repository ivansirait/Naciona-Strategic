<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/testimonials');
        $testimonials = json_decode($response->getContent(), true) ?: [];

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/testimonials', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/testimonials/{$id}");
        $testimonial = json_decode($response->getContent(), true);

        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $response = SubRequest::put("/api/testimonials/{$id}", $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/testimonials/{$id}");

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }
}
