<?php

namespace App\Observers;

use App\Models\Contact;
use App\Models\ActivityLog;

class ContactObserver
{
    public function created(Contact $contact): void
    {
        ActivityLog::create([
            'event_type' => 'contact_created',
            'contact_id' => $contact->id,
            'description' => "Created contact {$contact->name} ({$contact->company})"
        ]);
    }

    public function updated(Contact $contact): void
    {
        ActivityLog::create([
            'event_type' => 'contact_updated',
            'contact_id' => $contact->id,
            'description' => "Updated details for {$contact->name}"
        ]);
    }

    public function deleted(Contact $contact): void
    {
        ActivityLog::create([
            'event_type' => 'contact_deleted',
            'contact_id' => null,
            'description' => "Deleted contact {$contact->name}"
        ]);
    }
}
