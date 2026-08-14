<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ContactController extends Controller
{
    #[OA\Get(
        path: '/contacts',
        tags: ['Contacts'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of contact submissions',
            ),
        ],
    )]
    public function index()
    {
        return Contact::latest()->get();
    }

    #[OA\Post(
        path: '/contacts',
        tags: ['Contacts'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    required: ['name', 'email', 'message'],
                    properties: [
                        new OA\Property(property: 'name', type: 'string', maxLength: 255),
                        new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
                        new OA\Property(property: 'subject', type: 'string', maxLength: 255, nullable: true),
                        new OA\Property(property: 'message', type: 'string'),
                    ],
                ),
            ),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Contact created',
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
            ),
        ],
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($validated);

        return response()->json($contact, 201);
    }

    public function show(Contact $contact)
    {
        return $contact;
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name'    => 'sometimes|string|max:255',
            'email'   => 'sometimes|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'sometimes|string',
        ]);

        $contact->update($validated);

        return response()->json($contact);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}
