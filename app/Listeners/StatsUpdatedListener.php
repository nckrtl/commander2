<?php

namespace App\Listeners;

use App\Events\StatsUpdated;

class StatsUpdatedListener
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
    public function handle(StatsUpdated $event): void
    {
        ray($event);
    }
}
