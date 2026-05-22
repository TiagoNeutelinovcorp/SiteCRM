<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AutomationRuleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Automations/Index', [
            'rules' => AutomationRule::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        AutomationRule::create($request->validate([
            'name' => 'required|string|max:255',
            'trigger_days' => 'required|integer|min:1|max:365',
            'notify_user' => 'boolean',
        ]) + [
            'trigger_type' => 'no_activity',
            'action_type' => 'create_calendar_event',
            'is_active' => true,
        ]);

        return back()->with('success', 'Automação criada.');
    }

    public function update(Request $request, AutomationRule $automation): RedirectResponse
    {
        $this->authorize('update', $automation);

        $automation->update($request->validate([
            'name' => 'required|string|max:255',
            'trigger_days' => 'required|integer|min:1|max:365',
            'notify_user' => 'boolean',
            'is_active' => 'boolean',
        ]));

        return back()->with('success', 'Automação atualizada.');
    }

    public function destroy(AutomationRule $automation): RedirectResponse
    {
        $this->authorize('delete', $automation);
        $automation->delete();

        return back()->with('success', 'Automação removida.');
    }
}
