<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;

beforeEach(function () {
    $this->operator = User::factory()->operator()->create();
    $this->shipment = Shipment::factory()
        ->for(User::factory()->customer(), 'customer')
        ->for(Carrier::factory())
        ->for(Location::factory(), 'origin')
        ->for(Location::factory(), 'destination')
        ->for($this->operator, 'creator')
        ->create(['current_status' => Shipment::STATUS_CREATED]);
});

test('a valid forward transition is accepted', function () {
    $this->actingAs($this->operator)
        ->patchJson("/api/shipments/{$this->shipment->id}/status", ['status' => Shipment::STATUS_BOOKED])
        ->assertOk()
        ->assertJsonPath('data.current_status', Shipment::STATUS_BOOKED);

    $this->assertDatabaseHas('tracking_events', [
        'shipment_id' => $this->shipment->id,
        'status' => Shipment::STATUS_BOOKED,
    ]);
});

test('an invalid status transition is rejected with 422', function () {
    // CREATED -> DELIVERED skips the required intermediate statuses.
    $this->actingAs($this->operator)
        ->patchJson("/api/shipments/{$this->shipment->id}/status", ['status' => Shipment::STATUS_DELIVERED])
        ->assertUnprocessable()
        ->assertJsonPath('error', 'invalid_status_transition');
});

test('a terminal status cannot transition further', function () {
    $this->shipment->update(['current_status' => Shipment::STATUS_DELIVERED]);

    $this->actingAs($this->operator)
        ->patchJson("/api/shipments/{$this->shipment->id}/status", ['status' => Shipment::STATUS_CREATED])
        ->assertUnprocessable();
});
