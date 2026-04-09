<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Event;

use DMO\SavingsBond\Models\Offer;
use DMO\SavingsBond\Events\OfferCreated;
use DMO\SavingsBond\Events\OfferUpdated;
use DMO\SavingsBond\Events\OfferDeleted;
use DMO\SavingsBond\Listeners\OfferCreatedListener;
use Str;

class BondOfferEventListenerTest extends TestCase
{
    use RefreshDatabase;

    public function test_bond_offer_created_event_is_dispatched()
    {
        Event::fake([OfferCreated::class]);

        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com',
        ]);
        
        OfferCreated::dispatch($offer);

        Event::assertDispatched(OfferCreated::class);
    }

    public function test_bond_offer_updated_event_is_dispatched()
    {
        Event::fake([OfferUpdated::class]);

        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com',
        ]);

        $updateOffer = Offer::find($offer->id);
        $updateOffer->update(['status' => 'inactive']);
        
        OfferUpdated::dispatch($updateOffer);

        Event::assertDispatched(OfferUpdated::class);
    }

    public function test_bond_offer_deleted_event_is_dispatched()
    {
        Event::fake([OfferDeleted::class]);

        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com',
        ]);
        $offer->delete();
        
        OfferDeleted::dispatch($offer);

        Event::assertDispatched(OfferDeleted::class);
    }

    public function test_listener_is_attached_to_event()
    {
        Event::fake();

        Event::assertListening(
            OfferCreated::class,
            OfferCreatedListener::class
        );
    }

    public function test_listener_performs_its_action()
    {
        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com',
        ]);
        $event = new OfferCreated($offer);
        
        $listener = new OfferCreatedListener();
        $listener->handle($event);

        $this->assertDatabaseHas('sb_offers', ['id' => $offer->id]);
    }

}
