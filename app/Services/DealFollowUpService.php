<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\DealFollowUp;
use App\Models\DealFollowUpEmail;
use App\Models\DealStage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class DealFollowUpService
{
    public function startForDeal(Deal $deal): ?DealFollowUp
    {
        $stage = $deal->stage;
        if (! $stage || $stage->slug !== 'follow_up') {
            return null;
        }

        if ($deal->followUp()->where('status', 'active')->exists()) {
            return null;
        }

        return DealFollowUp::create([
            'tenant_id' => $deal->tenant_id,
            'deal_id' => $deal->id,
            'status' => 'active',
            'template_index' => 0,
            'next_send_at' => $this->nextBusinessSlot(),
            'started_at' => now(),
        ]);
    }

    public function cancelForDeal(Deal $deal, ?User $user = null, string $reason = 'manual'): void
    {
        $deal->followUp()->where('status', 'active')->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => $user?->id,
            'cancel_reason' => $reason,
            'next_send_at' => null,
        ]);
    }

    public function processDue(): int
    {
        $sent = 0;
        $active = DealFollowUp::query()
            ->where('status', 'active')
            ->where('next_send_at', '<=', now())
            ->with(['deal.person', 'deal.entity', 'deal.stage'])
            ->get();

        foreach ($active as $followUp) {
            if (! $this->isBusinessHours()) {
                $followUp->update(['next_send_at' => $this->nextBusinessSlot()]);
                continue;
            }

            if ($followUp->deal->stage?->slug !== 'follow_up') {
                $this->cancelForDeal($followUp->deal, null, 'stage_changed');
                continue;
            }

            if ($this->sendNext($followUp)) {
                $sent++;
            }
        }

        return $sent;
    }

    public function sendNext(DealFollowUp $followUp): bool
    {
        $templates = config('follow_up_templates');
        $index = $followUp->template_index % count($templates);
        $template = $templates[$index];
        $deal = $followUp->deal;
        $email = $deal->person?->email ?? $deal->entity?->email;

        if (! $email) {
            return false;
        }

        $subject = $template['subject'];
        $body = $template['body'];

        Mail::raw($body, function ($message) use ($email, $subject, $deal) {
            $message->to($email)->subject($subject.' — '.$deal->title);
        });

        DealFollowUpEmail::create([
            'deal_follow_up_id' => $followUp->id,
            'deal_id' => $deal->id,
            'template_index' => $index,
            'subject' => $subject,
            'body' => $body,
            'sent_at' => now(),
        ]);

        $followUp->update([
            'template_index' => $index + 1,
            'next_send_at' => $this->nextBusinessSlot()->addDays(config('crm.follow_up_interval_days', 2)),
        ]);

        app(AuditLogService::class)->log('follow_up.sent', $deal, ['template_index' => $index]);

        return true;
    }

    public function isBusinessHours(): bool
    {
        $now = Carbon::now(config('crm.business_timezone'));
        if ($now->isWeekend()) {
            return false;
        }
        $hour = (int) $now->format('G');

        return $hour >= config('crm.business_hours.start') && $hour < config('crm.business_hours.end');
    }

    public function nextBusinessSlot(): Carbon
    {
        $tz = config('crm.business_timezone');
        $slot = Carbon::now($tz)->setTime(config('crm.business_hours.start'), 0);

        if (! $this->isBusinessHours()) {
            if ($slot->isPast() || Carbon::now($tz)->hour >= config('crm.business_hours.end')) {
                $slot->addDay();
            }
            while ($slot->isWeekend()) {
                $slot->addDay();
            }
        }

        return $slot->timezone('UTC');
    }
}
