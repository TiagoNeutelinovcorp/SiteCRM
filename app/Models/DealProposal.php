<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DealProposal extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'deal_id', 'uploaded_by', 'file_path', 'original_name'];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function sends(): HasMany
    {
        return $this->hasMany(DealProposalSend::class);
    }
}
