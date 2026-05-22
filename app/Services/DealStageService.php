<?php

namespace App\Services;

use App\Models\DealStage;
use App\Models\Tenant;

class DealStageService
{
    /**
     * @return array<int, array{name: string, slug: string, sort_order: int, color: string, is_won?: bool, is_lost?: bool}>
     */
    public function defaultStages(): array
    {
        return [
            ['name' => 'Lead', 'slug' => 'lead', 'sort_order' => 1, 'color' => '#94a3b8'],
            ['name' => 'Proposta', 'slug' => 'proposal', 'sort_order' => 2, 'color' => '#3b82f6'],
            ['name' => 'Negociação', 'slug' => 'negotiation', 'sort_order' => 3, 'color' => '#8b5cf6'],
            ['name' => 'Follow Up', 'slug' => 'follow_up', 'sort_order' => 4, 'color' => '#f59e0b'],
            ['name' => 'Ganho', 'slug' => 'won', 'sort_order' => 5, 'color' => '#22c55e', 'is_won' => true],
            ['name' => 'Perdido', 'slug' => 'lost', 'sort_order' => 6, 'color' => '#ef4444', 'is_lost' => true],
        ];
    }

    public function seedDefaultsForTenant(Tenant $tenant): void
    {
        foreach ($this->defaultStages() as $stage) {
            DealStage::withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'slug' => $stage['slug']],
                [
                    'name' => $stage['name'],
                    'sort_order' => $stage['sort_order'],
                    'color' => $stage['color'],
                    'is_won' => $stage['is_won'] ?? false,
                    'is_lost' => $stage['is_lost'] ?? false,
                ],
            );
        }
    }
}
