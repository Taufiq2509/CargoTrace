<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Record one audit entry. Called by services after a meaningful change
     * (status transition, tracking event, exception update, etc.) — never
     * from controllers directly, so business logic and auditing stay together.
     */
    public function log(
        string $action,
        string $entityType,
        int $entityId,
        ?Authenticatable $actor,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $actor?->getAuthIdentifier(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
        ]);
    }
}
