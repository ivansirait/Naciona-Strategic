<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $response = SubRequest::get('/api/contacts');
        $contacts = json_decode($response->getContent(), true) ?: [];

        return view('admin.contacts.index', compact('contacts'));
    }

    public function show($id)
    {
        $response = SubRequest::get("/api/contacts/{$id}");
        $contact = json_decode($response->getContent(), true);

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy($id)
    {
        SubRequest::delete("/api/contacts/{$id}");

        return redirect()->route('admin.contacts.index')->with('success', 'Contact deleted.');
    }
}
