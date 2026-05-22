<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\DealActivity;
use App\Models\DealFollowUpEmail;
use App\Models\DealProposalSend;
use App\Models\AuditLog;
use Illuminate\Support\Collection;

class DealTimelineService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function forDeal(Deal $deal, ?string $filter = null): Collection
    {
        $items = collect();

        foreach ($deal->activities()->with('user')->latest()->get() as $activity) {
            $items->push($this->entry('activity', $activity->type, $activity->title, $activity->created_at, [
                'id' => $activity->id,
                'body' => $activity->body,
                'user' => $activity->user?->only(['id', 'name']),
                'scheduled_at' => $activity->scheduled_at,
            ]));
        }

        foreach (DealProposalSend::where('deal_id', $deal->id)->with('sender', 'proposal')->latest('sent_at')->get() as $send) {
            $items->push($this->entry('email', 'proposal', 'Proposta enviada ao cliente', $send->sent_at, [
                'id' => $send->id,
                'to' => $send->to_email,
                'subject' => $send->subject,
                'body' => $send->body,
                'user' => $send->sender?->only(['id', 'name']),
                'attachment' => $send->proposal?->original_name,
            ]));
        }

        foreach (DealFollowUpEmail::where('deal_id', $deal->id)->latest('sent_at')->get() as $email) {
            $items->push($this->entry('email', 'follow_up', 'Follow-up automático', $email->sent_at, [
                'id' => $email->id,
                'subject' => $email->subject,
                'body' => $email->body,
            ]));
        }

        AuditLog::query()
            ->where('auditable_type', Deal::class)
            ->where('auditable_id', $deal->id)
            ->with('user')
            ->latest()
            ->get()
            ->each(function (AuditLog $log) use ($items) {
                $items->push($this->entry('change', 'audit', $log->action, $log->created_at, [
                    'id' => $log->id,
                    'properties' => $log->properties,
                    'user' => $log->user?->only(['id', 'name']),
                ]));
            });

        if ($filter) {
            $items = $items->filter(fn ($i) => $i['category'] === $filter || $i['type'] === $filter);
        }

        return $items->sortByDesc('occurred_at')->values();
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    private function entry(string $category, string $type, string $title, $occurredAt, array $meta): array
    {
        return [
            'category' => $category,
            'type' => $type,
            'title' => $title,
            'occurred_at' => $occurredAt,
            'meta' => $meta,
        ];
    }
}
