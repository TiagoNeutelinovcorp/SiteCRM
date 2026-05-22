<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DealFollowUp extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'deal_id', 'status', 'template_index', 'next_send_at',
        'started_at', 'cancelled_at', 'cancelled_by', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'next_send_at' => 'datetime',
            'started_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function emails(): HasMany
    {
        return $this->hasMany(DealFollowUpEmail::class);
    }
}
