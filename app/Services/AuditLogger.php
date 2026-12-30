<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogger
{
    public function log(string $action, ?User $actor = null, ?int $subjectId = null, array|string $detail = ''): void
    {
        $encoded = is_array($detail)
            ? json_encode($detail, JSON_UNESCAPED_UNICODE)
            : $detail;

        AuditLog::create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'subject_id' => $subjectId,
            'detail' => $encoded ?: null,
            'created_at' => now(),
        ]);
    }
}
