<?php

namespace DMO\SavingsBond\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use DMO\SavingsBond\Events\OfferCreated;
use DMO\SavingsBond\Listeners\OfferCreatedListener;

class SavingsBondEventServiceProvider extends ServiceProvider
{

    protected $listen = [
        // OrganizationCreatedEvent::class => [
        //     OrganizationCreatedListener::class,
        // ]
        OfferCreated::class => [
            OfferCreatedListener::class,
        ]
    ];

    public function boot()
    {
        parent::boot();
    }
}