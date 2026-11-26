<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    // Lifecycle statuses, in valid forward order (see ShipmentService for transition rules).
    public const STATUS_CREATED = 'CREATED';
    public const STATUS_BOOKED = 'BOOKED';
    public const STATUS_PICKED_UP = 'PICKED_UP';
    public const STATUS_IN_TRANSIT = 'IN_TRANSIT';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const TERMINAL_STATUSES = [self::STATUS_DELIVERED, self::STATUS_CANCELLED];

    // Multi-modal transport modes
    public const MODE_ROAD = 'ROAD';
    public const MODE_SEA = 'SEA';
    public const MODE_AIR = 'AIR';
    public const MODE_MULTI_MODAL = 'MULTI_MODAL';

    // Automotive & Electronics specialized cargo categories
    public const CATEGORY_AUTOMOTIVE = 'AUTOMOTIVE';
    public const CATEGORY_ELECTRONICS = 'ELECTRONICS';
    public const CATEGORY_EV_BATTERY = 'EV_BATTERY';
    public const CATEGORY_PRECISION_TECH = 'PRECISION_TECH';

    protected $fillable = [
        'shipment_number', 'customer_id', 'carrier_id',
        'origin_location_id', 'destination_location_id',
        'cargo_type', 'transport_mode', 'cargo_category', 'vehicle_identifier',
        'weight_kg', 'volume_cbm',
        'expected_departure', 'expected_arrival', 'estimated_arrival',
        'current_status', 'is_delayed', 'delay_minutes', 'delay_severity',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expected_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'is_delayed' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    /** Chronological, append-only history. Never mutated after insert. */
    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_time');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function openExceptions(): HasMany
    {
        return $this->exceptions()->where('status', '!=', 'RESOLVED');
    }
}
