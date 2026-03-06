<?php

namespace App\Observers;

use App\Events\ParcelStateChanged;
use App\Models\Parcel;

class ParcelObserver
{
    public function saved(Parcel $parcel): void
    {
        if ($parcel->wasRecentlyCreated) {
            return;
        }

        if (!array_key_exists('state', $parcel->getChanges())) {
            return;
        }

        event(new ParcelStateChanged($parcel));
    }
}
