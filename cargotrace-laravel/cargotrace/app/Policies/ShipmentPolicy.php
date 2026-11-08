<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /** Listing is filtered per-role in the controller/query; this governs a single record. */
    public function view(User $user, Shipment $shipment): bool
    {
        return match ($user->role) {
            User::ROLE_ADMIN, User::ROLE_OPERATOR => true,
            User::ROLE_CUSTOMER => $shipment->customer_id === $user->id,
            default => false,
        };
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OPERATOR], true);
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OPERATOR], true);
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    /** Customer dilarang mengetahui riwayat perjalanan terbaru operasional kargo. */
    public function viewTracking(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OPERATOR], true);
    }

    public function addTracking(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OPERATOR], true);
    }

    public function manageExceptions(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OPERATOR], true);
    }
}
