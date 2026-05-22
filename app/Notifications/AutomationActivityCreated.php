<?php

namespace App\Notifications;

use App\Models\AutomationRule;
use App\Models\CalendarEvent;
use App\Models\Deal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AutomationActivityCreated extends Notification
{
    use Queueable;

    public function __construct(
        public Deal $deal,
        public AutomationRule $rule,
        public CalendarEvent $event,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Nova atividade automática',
            'message' => "Regra «{$this->rule->name}» criou atividade para «{$this->deal->title}».",
            'deal_id' => $this->deal->id,
            'event_id' => $this->event->id,
        ];
    }
}
