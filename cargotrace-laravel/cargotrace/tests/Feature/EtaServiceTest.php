<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;

beforeEach(function () {
    config(['cargotrace.delay_threshold_hours' => 12]);

    $this->shipment = Shipment::factory()
        ->for(User::factory()->customer(), 'customer')
        ->for(Carrier::factory())
        ->for(Location::factory(), 'origin')
        ->for(Location::factory(), 'destination')
        ->for(User::factory()->admin(), 'creator')
        ->create(['expected_arrival' => now()]);
});

test('on-time arrival is not flagged as delayed', function () {
    $shipment = app(EtaService::class)->recalculate($this->shipment, now()->subHour());

    expect($shipment->is_delayed)->toBeFalse();
    expect($shipment->delay_severity)->toBeNull();
});

test('a 4 hour delay is classified LOW under the 12h threshold', function () {
    $shipment = app(EtaService::class)->recalculate($this->shipment, now()->addHours(4));

    expect($shipment->is_delayed)->toBeTrue();
    expect($shipment->delay_severity)->toBe('LOW');
});

test('an 8 hour delay is classified MEDIUM under the 12h threshold', function () {
    $shipment = app(EtaService::class)->recalculate($this->shipment, now()->addHours(8));

    expect($shipment->delay_severity)->toBe('MEDIUM');
});

test('a 15 hour delay is classified HIGH under the 12h threshold', function () {
    $shipment = app(EtaService::class)->recalculate($this->shipment, now()->addHours(15));

    expect($shipment->delay_severity)->toBe('HIGH');
});
