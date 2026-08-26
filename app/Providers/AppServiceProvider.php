<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Contact;
use App\Models\Note;
use App\Observers\ContactObserver;
use App\Observers\NoteObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Contact::observe(ContactObserver::class);
        Note::observe(NoteObserver::class);
    }
}