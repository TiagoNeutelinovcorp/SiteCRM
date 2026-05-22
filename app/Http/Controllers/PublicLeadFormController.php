<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Entity;
use App\Models\LeadForm;
use App\Models\LeadFormSubmission;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicLeadFormController extends Controller
{
    public function show(string $slug): Response
    {
        $form = LeadForm::withoutGlobalScopes()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if ($form->captcha_enabled) {
            $a = random_int(1, 9);
            $b = random_int(1, 9);
            session(["captcha_{$slug}" => $a + $b]);
            session(["captcha_question_{$slug}" => "{$a} + {$b}"]);
        }

        return Inertia::render('Public/LeadForm', [
            'form' => $form->only(['id', 'name', 'slug', 'fields', 'confirmation_message', 'captcha_enabled']),
            'captchaQuestion' => session("captcha_question_{$slug}"),
        ]);
    }

    public function submit(Request $request, string $slug): RedirectResponse
    {
        $form = LeadForm::withoutGlobalScopes()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $rules = ['origin' => 'nullable|string|max:255'];
        foreach ($form->fields as $field) {
            $key = $field['name'];
            $rules[$key] = ($field['required'] ?? false) ? 'required|string|max:2000' : 'nullable|string|max:2000';
        }
        if ($form->captcha_enabled) {
            $rules['captcha'] = 'required|integer';
        }

        $data = $request->validate($rules);

        if ($form->captcha_enabled && (int) $data['captcha'] !== (int) session("captcha_{$slug}")) {
            return back()->withErrors(['captcha' => 'Captcha incorreto.']);
        }

        unset($data['captcha'], $data['origin']);
        $leadStage = DealStage::withoutGlobalScopes()
            ->where('tenant_id', $form->tenant_id)
            ->where('slug', 'lead')
            ->first();

        $owner = \App\Models\User::withoutGlobalScopes()
            ->where('tenant_id', $form->tenant_id)
            ->first();

        $name = $data['name'] ?? $data['email'] ?? 'Lead Web';
        $entity = Entity::withoutGlobalScopes()->create([
            'tenant_id' => $form->tenant_id,
            'name' => $name,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'status' => 'prospect',
        ]);

        $person = Person::withoutGlobalScopes()->create([
            'tenant_id' => $form->tenant_id,
            'entity_id' => $entity->id,
            'name' => $name,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        $deal = Deal::withoutGlobalScopes()->create([
            'tenant_id' => $form->tenant_id,
            'entity_id' => $entity->id,
            'person_id' => $person->id,
            'deal_stage_id' => $leadStage->id,
            'owner_id' => $owner->id,
            'title' => 'Lead: '.$name,
            'value' => 0,
            'description' => 'Origem: formulário público «'.$form->name.'»',
        ]);

        LeadFormSubmission::create([
            'lead_form_id' => $form->id,
            'deal_id' => $deal->id,
            'data' => $data,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'origin' => $request->input('origin'),
        ]);

        return back()->with('submitted', $form->confirmation_message ?? 'Obrigado! Entraremos em contacto em breve.');
    }
}
