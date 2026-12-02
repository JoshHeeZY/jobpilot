<?php

namespace App\Observers;

use App\Models\Application;
use App\Models\ApplicationEvent;

/**
 * Laravel calls these methods automatically whenever an Application is saved,
 * so the timeline fills itself no matter where the change came from
 * (dragging a card, the edit form, a test, the seeder...).
 */
class ApplicationObserver
{
    public function created(Application $application): void
    {
        $application->events()->create([
            'type' => ApplicationEvent::CREATED,
            'to_status' => $application->status,
        ]);
    }

    public function updated(Application $application): void
    {
        // Only record a timeline entry when the stage actually changed,
        // not when someone just edits the notes or salary.
        if (! $application->wasChanged('status')) {
            return;
        }

        $application->events()->create([
            'type' => ApplicationEvent::MOVED,
            'from_status' => $application->getOriginal('status'),
            'to_status' => $application->status,
        ]);
    }
}
