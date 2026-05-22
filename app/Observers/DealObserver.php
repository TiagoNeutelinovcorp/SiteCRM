<?php

namespace App\Observers;

use App\Models\Deal;
use App\Models\DealStage;
use App\Services\AiAgentService;
use App\Services\AuditLogService;
use App\Services\DealFollowUpService;

class DealObserver
{
    public function updating(Deal $deal): void
    {
        if ($deal->isDirty('deal_stage_id')) {
            $old = DealStage::find($deal->getOriginal('deal_stage_id'));
            $new = $deal->stage;
            app(AuditLogService::class)->log('deal.stage_changed', $deal, [
                'from' => $old?->name,
                'to' => $new?->name,
            ]);

            $followUp = app(DealFollowUpService::class);
            if ($new?->slug === 'follow_up') {
                $followUp->startForDeal($deal);
            } else {
                $followUp->cancelForDeal($deal, auth()->user(), 'stage_changed');
            }
        }
    }

    public function created(Deal $deal): void
    {
        app(AuditLogService::class)->log('deal.created', $deal);
        if ($deal->stage?->slug === 'follow_up') {
            app(DealFollowUpService::class)->startForDeal($deal);
        }
    }

    public function updated(Deal $deal): void
    {
        if ($deal->wasChanged() && ! $deal->wasChanged('last_activity_at')) {
            app(AiAgentService::class)->generateForUser($deal->owner);
        }
    }
}
