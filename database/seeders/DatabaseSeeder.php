<?php

namespace Database\Seeders;

use App\Models\AutomationRule;
use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Entity;
use App\Models\LeadForm;
use App\Models\Person;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Services\AiAgentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::create(['name' => 'Empresa Demo Lda', 'slug' => 'empresa-demo']);

        $user = User::factory()->create([
            'name' => 'Neutel',
            'email' => 'neutel@empresa.pt',
            'password' => Hash::make('12345678'),
            'tenant_id' => $tenant->id,
            'email_verified_at' => now(),
        ]);

        User::factory()->create([
            'name' => 'Maria Comercial',
            'email' => 'comercial@empresa.pt',
            'password' => Hash::make('CrmDemo2026!'),
            'tenant_id' => $tenant->id,
            'email_verified_at' => now(),
        ]);

        $entity = Entity::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Acme Lda',
            'vat' => 'PT123456789',
            'email' => 'geral@acme.pt',
            'phone' => '+351 210 000 000',
            'status' => 'active',
        ]);

        $person = Person::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'entity_id' => $entity->id,
            'name' => 'António Pinheiro',
            'email' => 'antonio@acme.pt',
            'phone' => '+351 912 000 000',
            'position' => 'Director Comercial',
        ]);

        $productA = Product::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Plano Enterprise',
            'sku' => 'ENT-001',
            'unit_price' => 2500,
        ]);

        $productB = Product::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Módulo Calendário Pro',
            'sku' => 'CAL-PRO',
            'unit_price' => 890,
        ]);

        $followStage = DealStage::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('slug', 'follow_up')->first();
        $negoStage = DealStage::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('slug', 'negotiation')->first();

        $deal1 = Deal::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'entity_id' => $entity->id,
            'person_id' => $person->id,
            'deal_stage_id' => $followStage->id,
            'owner_id' => $user->id,
            'title' => 'Implementação CRM',
            'value' => 15000,
            'probability' => 60,
            'expected_close_date' => now()->addMonth(),
            'last_activity_at' => now()->subDays(6),
        ]);

        $deal1->products()->attach($productA->id, ['quantity' => 3, 'unit_price' => 2500]);
        $deal1->products()->attach($productB->id, ['quantity' => 2, 'unit_price' => 890]);

        Deal::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'entity_id' => $entity->id,
            'person_id' => $person->id,
            'deal_stage_id' => $negoStage->id,
            'owner_id' => $user->id,
            'title' => 'Renovação anual',
            'value' => 8200,
            'probability' => 40,
            'last_activity_at' => now()->subDays(2),
        ]);

        AutomationRule::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Sem atividade 7 dias',
            'trigger_type' => 'no_activity',
            'trigger_days' => 7,
            'action_type' => 'create_calendar_event',
            'notify_user' => true,
            'is_active' => true,
        ]);

        LeadForm::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Pedido de contacto',
            'slug' => 'contacto-web',
            'fields' => [
                ['name' => 'name', 'label' => 'Nome', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Telefone', 'type' => 'phone', 'required' => false],
                ['name' => 'message', 'label' => 'Mensagem', 'type' => 'textarea', 'required' => false],
            ],
            'confirmation_message' => 'Obrigado! A nossa equipa entrará em contacto em breve.',
            'captcha_enabled' => true,
            'is_active' => true,
        ]);

        app(\App\Services\DealFollowUpService::class)->startForDeal(
            Deal::withoutGlobalScopes()->find($deal1->id)
        );

        app(AiAgentService::class)->generateForUser($user);
    }
}
