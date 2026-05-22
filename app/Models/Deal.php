<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Deal extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'entity_id',
        'person_id',
        'deal_stage_id',
        'owner_id',
        'title',
        'value',
        'probability',
        'expected_close_date',
        'description',
        'last_activity_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'expected_close_date' => 'date',
            'last_activity_at' => 'datetime',
        ];
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(DealStage::class, 'deal_stage_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'deal_product')
            ->withPivot(['quantity', 'unit_price'])
            ->withTimestamps();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(DealActivity::class);
    }

    public function calendarEvents(): MorphMany
    {
        return $this->morphMany(CalendarEvent::class, 'eventable');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(DealProposal::class);
    }

    public function followUp(): HasMany
    {
        return $this->hasMany(DealFollowUp::class);
    }

    public function automationRuns(): HasMany
    {
        return $this->hasMany(AutomationRun::class);
    }

    public function activeFollowUp(): ?DealFollowUp
    {
        return $this->followUp()->where('status', 'active')->latest()->first();
    }
}
