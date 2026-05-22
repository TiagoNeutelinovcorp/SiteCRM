<?php

namespace App\Services;

use App\Models\AutomationRule;
use App\Models\AutomationRun;
use App\Models\CalendarEvent;
use App\Models\Deal;
use App\Notifications\AutomationActivityCreated;
use Illuminate\Support\Facades\Notification;

class AutomationService
{
    public function processAll(): int
    {
        $count = 0;
        AutomationRule::query()->where('is_active', true)->each(function (AutomationRule $rule) use (&$count) {
            $count += $this->processRule($rule);
        });

        return $count;
    }

    public function processRule(AutomationRule $rule): int
    {
        if ($rule->trigger_type !== 'no_activity') {
            return 0;
        }

        $created = 0;
        $cutoff = now()->subDays($rule->trigger_days);

        Deal::withoutGlobalScopes()
            ->where('tenant_id', $rule->tenant_id)
            ->where(function ($q) use ($cutoff) {
                $q->where('last_activity_at', '<', $cutoff)
                    ->orWhereNull('last_activity_at');
            })
            ->whereDoesntHave('automationRuns', fn ($q) => $q
                ->where('automation_rule_id', $rule->id)
                ->where('ran_at', '>=', $cutoff))
            ->with('owner')
            ->each(function (Deal $deal) use ($rule, &$created) {
                $event = CalendarEvent::create([
                    'tenant_id' => $deal->tenant_id,
                    'eventable_type' => Deal::class,
                    'eventable_id' => $deal->id,
                    'owner_id' => $deal->owner_id,
                    'title' => 'Follow-up: '.$deal->title,
                    'description' => "Atividade automática — sem interação há {$rule->trigger_days} dias.",
                    'type' => 'task',
                    'start_at' => now()->addDay()->setTime(10, 0),
                    'end_at' => now()->addDay()->setTime(10, 30),
                ]);

                AutomationRun::create([
                    'automation_rule_id' => $rule->id,
                    'deal_id' => $deal->id,
                    'calendar_event_id' => $event->id,
                    'ran_at' => now(),
                ]);

                if ($rule->notify_user && $deal->owner) {
                    Notification::send($deal->owner, new AutomationActivityCreated($deal, $rule, $event));
                }

                app(AuditLogService::class)->log('automation.triggered', $deal, ['rule_id' => $rule->id]);
                $created++;
            });

        return $created;
    }
}
