<?php

namespace App\Providers;

use App\Events\ParcelStateChanged;
use Illuminate\Support\ServiceProvider;
use App\Listeners\ParcelStateChanged as ParcelStateChangedListener;

class EventServiceProvider extends ServiceProvider
{

    protected $listen = [
      ParcelStateChanged::class => [
          ParcelStateChangedListener::class,
      ]
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
