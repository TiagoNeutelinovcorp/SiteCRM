<?php

namespace App\Services;

use App\Models\AiSuggestion;
use App\Models\Deal;
use App\Models\DealActivity;
use App\Models\User;
use Carbon\Carbon;

class AiAgentService
{
    public function generateForUser(User $user): int
    {
        $count = 0;
        Deal::query()
            ->where('owner_id', $user->id)
            ->with(['person', 'entity', 'stage', 'activities'])
            ->each(function (Deal $deal) use ($user, &$count) {
                foreach ($this->suggestionsForDeal($deal) as $suggestion) {
                    if (AiSuggestion::where('deal_id', $deal->id)
                        ->where('type', $suggestion['type'])
                        ->where('status', 'pending')
                        ->exists()) {
                        continue;
                    }
                    AiSuggestion::create([
                        'tenant_id' => $user->tenant_id,
                        'user_id' => $user->id,
                        'deal_id' => $deal->id,
                        ...$suggestion,
                        'status' => 'pending',
                        'suggested_at' => now(),
                    ]);
                    $count++;
                }
            });

        return $count;
    }

    public function generateDaily(): int
    {
        $total = 0;
        User::whereNotNull('tenant_id')->each(fn (User $u) => $total += $this->generateForUser($u));

        return $total;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function suggestionsForDeal(Deal $deal): array
    {
        $suggestions = [];
        $daysSince = $deal->last_activity_at
            ? Carbon::parse($deal->last_activity_at)->diffInDays(now())
            : 999;

        if ($daysSince >= 5) {
            $suggestions[] = [
                'type' => 'call',
                'title' => 'Telefonar ao cliente — '.$deal->title,
                'reason' => "O cliente demonstrou interesse mas não houve atualização nos últimos {$daysSince} dias. Sugiro marcar uma chamada de acompanhamento.",
                'payload' => ['action' => 'create_activity', 'activity_type' => 'call'],
            ];
        }

        $lastNote = $deal->activities->where('type', 'note')->sortByDesc('created_at')->first();
        if ($lastNote && str_contains(mb_strtolower($lastNote->body ?? ''), 'informação') && $daysSince >= 2) {
            $suggestions[] = [
                'type' => 'follow_up',
                'title' => 'Enviar follow-up com informação',
                'reason' => 'Detetámos que o cliente pediu informação mas pode não ter recebido resposta completa.',
                'payload' => ['action' => 'send_follow_up'],
            ];
        }

        if ($deal->stage?->slug === 'proposal') {
            $suggestions[] = [
                'type' => 'proposal',
                'title' => 'Confirmar receção da proposta',
                'reason' => 'O negócio está em Proposta — vale a pena confirmar se o cliente recebeu e analisou o documento.',
                'payload' => ['action' => 'open_deal'],
            ];
        }

        return $suggestions;
    }

    public function accept(AiSuggestion $suggestion): void
    {
        $suggestion->update(['status' => 'accepted', 'acted_at' => now()]);
        $deal = $suggestion->deal;
        if (! $deal) {
            return;
        }

        $payload = $suggestion->payload ?? [];
        if (($payload['action'] ?? '') === 'create_activity') {
            DealActivity::create([
                'tenant_id' => $deal->tenant_id,
                'deal_id' => $deal->id,
                'user_id' => $suggestion->user_id,
                'type' => $payload['activity_type'] ?? 'call',
                'title' => $suggestion->title,
                'scheduled_at' => now()->addDay(),
            ]);
            $deal->update(['last_activity_at' => now()]);
        }
    }
}
