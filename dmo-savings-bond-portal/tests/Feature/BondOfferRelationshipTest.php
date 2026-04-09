<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use DMO\SavingsBond\Models\Offer;
use DMO\SavingsBond\Models\Subscription;
use DMO\SavingsBond\Models\Broker;
use DMO\SavingsBond\Models\Bid;

class BondOfferRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Subscription relationship test with offer
     *
     * @return void
     */
    public function test_offer_has_one_subscription_relationship()
    {
        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com'
        ]);

        $broker = Broker::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'broker_code' => '29JSK',
            'full_name' => 'Johnny Smart',
            'short_name' => 'BEB'
        ]);

        $subscription = Subscription::create([
            'offer_id' => $offer->id,
            'organization_id' => $this->test_org->id,
            'user_id' => $this->test_user->id,
            'broker_id' => $broker->id,
            'broker_code' => '29JSK',
            'broker_name' => 'TEST',
            'status' => 'active',
            'price_per_unit' => 1,
            'total_price' => 10,
            'interest_rate_pct' => 3,
            'offer_start_date' => '2026-04-23',
            'offer_end_date' => '15',
            'offer_settlement_date' => '2026-04-30',
            'offer_maturity_date' => '2026-04-30',
            'investor_email' => 'john.doe@test.com',
            'first_name' => 'Johnny',
            'middle_name' => 'Jane',
            'last_name' => 'Doe',
            'origin_geo_zone' => 'sabongari',
            'origin_lga' => 'oyi',
            'address_street' => '1st avenue',
            'address_town' => 'gabon',
            'address_state' => 'Kastina',
            'bank_account_name' => 'James Atuma',
            'bank_account_number' => '0019283994',
            'bank_name' => 'First bank',
            'bank_verification_number' => '2223849203',
            'national_id_number' => '900192JHS',
            'cscs_id_number' => '8394H',
            'chn_id_number' => 'PSWY2893'
        ]);

        $result = $subscription->offer;

        $this->assertEquals($offer->id, $result->id);
        $this->assertInstanceOf(Offer::class, $subscription->offer);
    }

    public function test_offer_has_one_bid_relationship()
    {
        $offer = Offer::create([
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'test@app.com'
        ]);
        
        $bid = Bid::create([
            'organization_id' => $this->test_org->id,
            'offer_id' => $offer->id,
            'user_id' => $this->test_user->id,
            'status' => 'active',
            'price_per_unit' => 3,
            'total_price' => 200
        ]);

        $result = $bid->offer;

        $this->assertEquals($offer->id, $result->id);
        $this->assertInstanceOf(Offer::class, $bid->offer);
    }
}
