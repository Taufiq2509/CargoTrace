<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;

beforeEach(function () {
    $this->carrier = Carrier::factory()->create();
    $this->origin = Location::factory()->create(['name' => 'Tokyo Port', 'latitude' => 35.6197, 'longitude' => 139.7788]);
    $this->destination = Location::factory()->create(['name' => 'LA Port', 'latitude' => 33.7432, 'longitude' => -118.2673]);
});

test('tracking events are historical and append without overwriting previous events', function () {
    $operator = User::factory()->operator()->create(['name' => 'Oscar Operator']);
    $customer = User::factory()->customer()->create();

    $shipment = Shipment::factory()->for($customer, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($operator, 'creator')->create();

    // 1. First event
    $time1 = now()->subHours(5);
    $this->actingAs($operator)->postJson("/api/shipments/{$shipment->id}/tracking", [
        'event_time' => $time1->toIso8601String(),
        'location_id' => $this->origin->id,
        'description' => 'Container loaded onto vessel at Tokyo',
        'is_exception' => false,
    ])->assertCreated();

    // 2. Second event
    $time2 = now()->subHours(2);
    $this->actingAs($operator)->postJson("/api/shipments/{$shipment->id}/tracking", [
        'event_time' => $time2->toIso8601String(),
        'latitude' => 34.5000,
        'longitude' => 150.2000,
        'description' => 'Vessel en route Pacific Ocean',
        'is_exception' => false,
    ])->assertCreated();

    // Verify both events exist in database (no overwrite)
    expect($shipment->trackingEvents()->count())->toBe(2);

    // Verify chronological order
    $events = $this->actingAs($customer)->getJson("/api/shipments/{$shipment->id}/tracking")
        ->assertOk()
        ->json('data');

    expect($events)->toHaveCount(2);
    expect($events[0]['description'])->toBe('Container loaded onto vessel at Tokyo');
    expect($events[1]['description'])->toBe('Vessel en route Pacific Ocean');
    expect($events[0]['is_exception'])->toBeFalse();
});

test('validates that event timestamp cannot be earlier than previous event', function () {
    $operator = User::factory()->operator()->create();
    $customer = User::factory()->customer()->create();

    $shipment = Shipment::factory()->for($customer, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($operator, 'creator')->create();

    // Add first event at 12:00
    TrackingEvent::create([
        'shipment_id' => $shipment->id,
        'event_time' => now()->subHours(2),
        'description' => 'Vessel departure',
        'created_by' => $operator->id,
    ]);

    // Try to add event with earlier timestamp (subHours(4))
    $this->actingAs($operator)->postJson("/api/shipments/{$shipment->id}/tracking", [
        'event_time' => now()->subHours(4)->toIso8601String(),
        'description' => 'Invalid backward timestamp',
    ])->assertStatus(422)
      ->assertJsonValidationErrors(['event_time']);
});

test('distinguishes normal events and exception events on timeline', function () {
    $operator = User::factory()->operator()->create();
    $customer = User::factory()->customer()->create();

    $shipment = Shipment::factory()->for($customer, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($operator, 'creator')->create();

    TrackingEvent::create([
        'shipment_id' => $shipment->id,
        'event_time' => now()->subHours(3),
        'status' => 'IN_TRANSIT',
        'description' => 'Normal sailing',
        'is_exception' => false,
        'created_by' => $operator->id,
    ]);

    TrackingEvent::create([
        'shipment_id' => $shipment->id,
        'event_time' => now()->subHour(),
        'status' => 'IN_TRANSIT',
        'description' => 'High swell waves detected',
        'is_exception' => true,
        'created_by' => $operator->id,
    ]);

    $res = $this->actingAs($customer)->getJson("/api/shipments/{$shipment->id}/tracking")
        ->assertOk()
        ->json('data');

    expect($res[0]['is_exception'])->toBeFalse();
    expect($res[1]['is_exception'])->toBeTrue();
});

test('customer can only view their own shipment timeline and is forbidden from others', function () {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();

    $shipmentA = Shipment::factory()->for($customerA, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    $shipmentB = Shipment::factory()->for($customerB, 'customer')
        ->for($this->carrier)->for($this->origin, 'origin')->for($this->destination, 'destination')
        ->for($admin, 'creator')->create();

    // Customer A can view Shipment A
    $this->actingAs($customerA)->getJson("/api/shipments/{$shipmentA->id}/tracking")->assertOk();

    // Customer A forbidden from Shipment B
    $this->actingAs($customerA)->getJson("/api/shipments/{$shipmentB->id}/tracking")->assertForbidden();
});
