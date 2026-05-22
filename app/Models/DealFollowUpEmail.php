<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealFollowUpEmail extends Model
{
    protected $fillable = [
        'deal_follow_up_id', 'deal_id', 'template_index', 'subject', 'body', 'sent_at',
    ];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }

    public function followUp(): BelongsTo
    {
        return $this->belongsTo(DealFollowUp::class, 'deal_follow_up_id');
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }
}
