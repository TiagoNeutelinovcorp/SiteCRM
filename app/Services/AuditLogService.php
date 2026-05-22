<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogService
{
    public function log(string $action, ?Model $auditable = null, array $properties = [], ?Request $request = null): AuditLog
    {
        $user = auth()->user();

        return AuditLog::create([
            'tenant_id' => $user?->tenant_id ?? $auditable?->tenant_id,
            'user_id' => $user?->id,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'action' => $action,
            'properties' => $properties,
            'ip_address' => $request?->ip(),
        ]);
    }
}
