<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class ParcelStateChanged
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        // Nothing to do here
    }

    /**
     * Handle the event.
     */
    public function handle(\App\Events\ParcelStateChanged $event): void
    {
        $parcel = $event->parcel->refresh();

        // To do : whatever that we want do

        \Log::info("Parcel State Changed to {$parcel->getRawOriginal('state')}");

//        Mail::send('some.template' );

    }
}
