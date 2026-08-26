<?php

namespace App\Observers;

use App\Models\Note;
use App\Models\ActivityLog;

class NoteObserver
{
    public function created(Note $note): void
    {
        ActivityLog::create([
            'event_type' => 'note_added',
            'contact_id' => $note->contact_id,
            'description' => "Added a note to contact #{$note->contact_id}"
        ]);
    }

    public function deleted(Note $note): void
    {
        ActivityLog::create([
            'event_type' => 'note_deleted',
            'contact_id' => $note->contact_id,
            'description' => "Removed a note from contact #{$note->contact_id}"
        ]);
    }
}
