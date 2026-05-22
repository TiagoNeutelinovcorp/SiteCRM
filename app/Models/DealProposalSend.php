<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealProposalSend extends Model
{
    protected $fillable = [
        'deal_id', 'deal_proposal_id', 'sent_by', 'to_email', 'subject', 'body', 'sent_at',
    ];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(DealProposal::class, 'deal_proposal_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
