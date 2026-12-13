<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $guarded = [];

    protected $casts = ['details' => 'array'];

    public static function record(
        string $action,
        ?User $user = null,
        ?int $documentId = null,
        array $details = [],
        ?string $email = null,
    ): self {
        $request = request();

        return static::create([
            'user_id' => $user?->id,
            'document_id' => $documentId,
            'action' => $action,
            'email' => $email ?? $user?->email,
            // Cf-Connecting-Ip = vraie IP du client vue par Cloudflare
            'ip' => $request->header('Cf-Connecting-Ip') ?: $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'details' => $details ?: null,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
