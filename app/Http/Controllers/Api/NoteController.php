<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request, $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $note = $contact->notes()->create($validated);
        return response()->json($note, 201);
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();
        return response()->json(['message' => 'Note deleted']);
    }
}
