<?php

namespace App\Listeners;

use App\Events\UserUpdated;

class UserUpdatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserUpdated $event): void
    {
        dd($event->user->getChanges());
    }
}
