<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Tag;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function store(Request $request, $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        $validated = $request->validate([
            'tag' => 'required|string|max:50',
        ]);

        $tag = Tag::firstOrCreate(['name' => strtolower(trim($validated['tag']))]);
        $contact->tags()->syncWithoutDetaching([$tag->id]);

        ActivityLog::create([
            'event_type' => 'tag_added',
            'contact_id' => $contact->id,
            'description' => "Added tag '{$tag->name}' to {$contact->name}"
        ]);

        return response()->json($contact->load('tags'), 200);
    }

    public function destroy($contactId, $tagId)
    {
        $contact = Contact::findOrFail($contactId);
        $contact->tags()->detach($tagId);

        ActivityLog::create([
            'event_type' => 'tag_removed',
            'contact_id' => $contact->id,
            'description' => "Removed tag from {$contact->name}"
        ]);

        return response()->json(['message' => 'Tag detached']);
    }
}
