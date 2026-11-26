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

test('a customer can view timeline for their own shipment but is forbidden from others', function () {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();

    $ownShipment = Shipment::factory()->for($customerA, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $otherShipment = Shipment::factory()->for($customerB, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $this->actingAs($customerA)->getJson("/api/shipments/{$ownShipment->id}/tracking")
        ->assertOk();

    $this->actingAs($customerA)->getJson("/api/shipments/{$otherShipment->id}/tracking")
        ->assertForbidden();
});

test('a customer can only see relevant exceptions and notifications', function () {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();

    $ownShipment = Shipment::factory()->for($customerA, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $otherShipment = Shipment::factory()->for($customerB, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    \App\Models\ShipmentException::create([
        'shipment_id' => $ownShipment->id,
        'reported_by' => $admin->id,
        'type' => 'WEATHER_DELAY',
        'severity' => 'MEDIUM',
        'status' => 'OPEN',
        'detected_at' => now(),
    ]);

    \App\Models\ShipmentException::create([
        'shipment_id' => $otherShipment->id,
        'reported_by' => $admin->id,
        'type' => 'CUSTOMS_HOLD',
        'severity' => 'HIGH',
        'status' => 'OPEN',
        'detected_at' => now(),
    ]);

    // Customer A only sees exception for own shipment
    $this->actingAs($customerA)->getJson('/api/exceptions')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.type', 'WEATHER_DELAY');

    // Customer A cannot view exceptions of customer B shipment directly
    $this->actingAs($customerA)->getJson("/api/shipments/{$otherShipment->id}/exceptions")
        ->assertForbidden();

    // Customer A can view exceptions of own shipment
    $this->actingAs($customerA)->getJson("/api/shipments/{$ownShipment->id}/exceptions")
        ->assertOk();

    // Notifications: Customer A only sees own notifications
    \App\Models\Notification::create([
        'user_id' => $customerA->id,
        'type' => 'DEFAULT',
        'title' => 'For A',
        'message' => 'Notification for customer A',
    ]);
    \App\Models\Notification::create([
        'user_id' => $customerB->id,
        'type' => 'DEFAULT',
        'title' => 'For B',
        'message' => 'Notification for customer B',
    ]);

    $res = $this->actingAs($customerA)->getJson('/api/notifications')
        ->assertOk();
    $titles = collect($res->json('data'))->pluck('title');
    expect($titles)->toContain('For A');
    expect($titles)->not->toContain('For B');
});


