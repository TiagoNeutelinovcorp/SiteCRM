<?php

namespace App\Http\Controllers;

use App\Models\LeadForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LeadFormController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('LeadForms/Index', [
            'forms' => LeadForm::withCount('submissions')->latest()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('LeadForms/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array|min:1',
            'fields.*.name' => 'required|string',
            'fields.*.label' => 'required|string',
            'fields.*.type' => 'required|in:text,email,phone,textarea',
            'fields.*.required' => 'boolean',
            'confirmation_message' => 'nullable|string',
            'captcha_enabled' => 'boolean',
        ]);

        LeadForm::create([
            ...$validated,
            'slug' => Str::slug($validated['name']).'-'.Str::random(6),
            'is_active' => true,
        ]);

        return redirect()->route('lead-forms.index')->with('success', 'Formulário criado.');
    }

    public function edit(LeadForm $leadForm): Response
    {
        return Inertia::render('LeadForms/Edit', ['form' => $leadForm]);
    }

    public function update(Request $request, LeadForm $leadForm): RedirectResponse
    {
        $leadForm->update($request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array',
            'confirmation_message' => 'nullable|string',
            'captcha_enabled' => 'boolean',
            'is_active' => 'boolean',
        ]));

        return back()->with('success', 'Formulário atualizado.');
    }
}
