<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;

beforeEach(function () {
    $this->carrier = Carrier::factory()->create();
    $this->origin = Location::factory()->create();
    $this->destination = Location::factory()->create();
});

test('a customer cannot create a shipment', function () {
    $customer = User::factory()->customer()->create();

    $response = $this->actingAs($customer)->postJson('/api/shipments', [
        'customer_id' => $customer->id,
        'carrier_id' => $this->carrier->id,
        'origin_location_id' => $this->origin->id,
        'destination_location_id' => $this->destination->id,
        'cargo_type' => 'Electronics',
        'expected_departure' => now()->addDay(),
        'expected_arrival' => now()->addDays(5),
    ]);

    $response->assertForbidden();
});

test('an operator can create a shipment', function () {
    $operator = User::factory()->operator()->create();
    $customer = User::factory()->customer()->create();

    $response = $this->actingAs($operator)->postJson('/api/shipments', [
        'customer_id' => $customer->id,
        'carrier_id' => $this->carrier->id,
        'origin_location_id' => $this->origin->id,
        'destination_location_id' => $this->destination->id,
        'cargo_type' => 'Electronics',
        'expected_departure' => now()->addDay(),
        'expected_arrival' => now()->addDays(5),
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('shipments', ['cargo_type' => 'Electronics', 'current_status' => 'CREATED']);
});

test('a customer can only see their own shipments', function () {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();

    $ownShipment = Shipment::factory()->for($customerA, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $otherShipment = Shipment::factory()->for($customerB, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $this->actingAs($customerA)->getJson('/api/shipments')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $ownShipment->id);

    $this->actingAs($customerA)->getJson("/api/shipments/{$otherShipment->id}")
        ->assertForbidden();
});

test('only admin can access audit logs and user management', function () {
    $admin = User::factory()->admin()->create();
    $operator = User::factory()->operator()->create();
    $customer = User::factory()->customer()->create();

    $this->actingAs($customer)->getJson('/api/audit-logs')->assertForbidden();
    $this->actingAs($operator)->getJson('/api/audit-logs')->assertForbidden();
    $this->actingAs($admin)->getJson('/api/audit-logs')->assertOk();

    $this->actingAs($customer)->getJson('/api/users')->assertForbidden();
    $this->actingAs($operator)->getJson('/api/users')->assertForbidden();
    $this->actingAs($admin)->getJson('/api/users')->assertOk();
});

test('customer cannot access shipment tracking timeline or operational status', function () {
    $customer = User::factory()->customer()->create();
    $operator = User::factory()->operator()->create();
    $admin = User::factory()->admin()->create();

    $shipment = Shipment::factory()->for($customer, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create(['current_status' => Shipment::STATUS_IN_TRANSIT]);

    // Customer gets 403 when requesting tracking events
    $this->actingAs($customer)->getJson("/api/shipments/{$shipment->id}/tracking")
        ->assertForbidden();

    // Operator and Admin can access tracking events
    $this->actingAs($operator)->getJson("/api/shipments/{$shipment->id}/tracking")
        ->assertOk();
    $this->actingAs($admin)->getJson("/api/shipments/{$shipment->id}/tracking")
        ->assertOk();

    // Customer does not receive operational status in shipment resource
    $customerShipmentRes = $this->actingAs($customer)->getJson("/api/shipments/{$shipment->id}")
        ->assertOk();
    expect($customerShipmentRes->json('data.current_status'))->toBeNull();

    // Operator and Admin receive operational status
    $operatorShipmentRes = $this->actingAs($operator)->getJson("/api/shipments/{$shipment->id}")
        ->assertOk();
    expect($operatorShipmentRes->json('data.current_status'))->toBe(Shipment::STATUS_IN_TRANSIT);
});


