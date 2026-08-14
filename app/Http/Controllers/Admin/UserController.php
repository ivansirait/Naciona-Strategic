<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/users');
        $users = json_decode($response->getContent(), true) ?: [];

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $response = SubRequest::post('/api/users', $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit($id)
    {
        $response = SubRequest::get("/api/users/{$id}");
        $user = json_decode($response->getContent(), true);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $response = SubRequest::put("/api/users/{$id}", $request->all());

        if ($response->getStatusCode() === 422) {
            return back()->withErrors(json_decode($response->getContent(), true))->withInput();
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/users/{$id}");

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
