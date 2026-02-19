<?php

namespace App\Listeners;

use App\Events\ReleaseSaved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class TriggerReleaseTranslation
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
    public function handle(ReleaseSaved $event): void
    {
        // TODO: Dispatch Lingo BYO-LLM Queue Job.
    }
}
