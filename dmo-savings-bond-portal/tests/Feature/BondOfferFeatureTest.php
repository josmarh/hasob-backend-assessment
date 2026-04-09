<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BondOfferFeatureTest extends TestCase
{
    use RefreshDatabase;

    // test for at least two validation
    public function test_createEndpoint_should_throw_error_if_user_not_provide_inputs(): void
    {
        $validate = $this->postJson('/api/sb-api/offers', []);

        $errors = $validate->original;

        $this->assertEquals(9, count($errors['errors']));
    }

    public function test_createEndpoint_should_throw_error_if_organizationId_not_provided(): void
    {
        $validate = $this->postJson('/api/sb-api/offers', [
            'organization_id' => null,
            'status' => 'active',
            'offer_title' => 'obed@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $errors = $validate->original;

        $this->assertEquals(1, count($errors['errors']));
    }

    public function test_createEndpoint_should_throw_error_if_offer_title_not_valid_email(): void
    {
        $validate = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'not an email',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $errors = $validate->original;

        $this->assertEquals(1, count($errors['errors']));
    }

    /**
     * Create new offer test
     */
    public function test_should_create_bond_offer(): void
    {
        $response = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'message' => 'Offer saved successfully',
            'success' => true
        ]);
    }

    /**
     * Update test depends on create test
     */
    public function test_should_update_bond_offer(): void
    {
        // Create
        $createResponse = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $createResponse->assertStatus(200);
        $createResponse->assertJsonStructure([
            'data',
            'message',
            'success'
        ]);
        $createId = $createResponse->json('data.id');

        $this->assertDatabaseHas('sb_offers', ['id' => $createId]);

        // Update
        $response = $this->putJson("/api/sb-api/offers/{$createId}", [
            'organization_id' => $this->test_org->id,
            'status' => 'inactive',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 250,
            'max_units_per_investor' => 25,
            'interest_rate_pct' => 5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'message' => 'Offer updated successfully',
            'success' => true
        ]);
    }
    
    /**
     * List all bond offers 
     */
    public function test_should_fetch_all_bond_offers(): void
    {
        $createResponse = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $createResponse->assertStatus(200);
        $createResponse->assertJsonStructure([
            'data',
            'message',
            'success'
        ]);
        $createId = $createResponse->json('data.id');

        $this->assertDatabaseHas('sb_offers', ['id' => $createId]);

        // Fetch all bond offers
        $response = $this->getJson('/api/sb-api/offers');
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /**
     * Show bong offer
     */
    public function test_should_fetch_specific_bond_offer(): void
    {
        $createResponse = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $createResponse->assertStatus(200);
        $createResponse->assertJsonStructure([
            'data',
            'message',
            'success'
        ]);
        $createId = $createResponse->json('data.id');

        $this->assertDatabaseHas('sb_offers', ['id' => $createId]);

        // Show offer
        $response = $this->getJson("/api/sb-api/offers/{$createId}");
        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Offer retrieved successfully']);
    }

    /**
     * Delete bond offer
     */
    public function test_should_delete_bond_offer(): void
    {
        $createResponse = $this->postJson('/api/sb-api/offers', [
            'organization_id' => $this->test_org->id,
            'status' => 'active',
            'offer_title' => 'offer@test.com',
            'price_per_unit' => 200,
            'max_units_per_investor' => 20,
            'interest_rate_pct' => 3.5,
            'offer_start_date' => '2026-04-10',
            'offer_end_date' => '2026-04-30',
            'offer_settlement_date' => '2026-04-15',
            'offer_maturity_date' => '2026-05-10',
            'tenor_years' => 1
        ]);

        $createResponse->assertStatus(200);
        $createResponse->assertJsonStructure([
            'data',
            'message',
            'success'
        ]);
        $createId = $createResponse->json('data.id');

        $this->assertDatabaseHas('sb_offers', ['id' => $createId]);

        // Delete
        $deleteResponse = $this->deleteJson("/api/sb-api/offers/{$createId}");
        $deleteResponse->assertStatus(200);
        $deleteResponse->assertJsonFragment(['message' => 'Offer deleted successfully']);

        $this->assertSoftDeleted('sb_offers', ['id' => $createId]);
    }
}
