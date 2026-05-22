<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Entity;
use App\Models\Person;
use App\Models\User;
use App\Services\DealProposalService;
use App\Services\DealTimelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DealController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Deal::class);

        $stages = DealStage::orderBy('sort_order')->get();

        $dealsQuery = Deal::query()
            ->with(['entity:id,name', 'person:id,name', 'owner:id,name'])
            ->when($request->owner_id, fn ($q, $id) => $q->where('owner_id', $id))
            ->when($request->expected_from, fn ($q, $d) => $q->whereDate('expected_close_date', '>=', $d))
            ->when($request->expected_to, fn ($q, $d) => $q->whereDate('expected_close_date', '<=', $d))
            ->when($request->min_value, fn ($q, $v) => $q->where('value', '>=', $v));

        $deals = $dealsQuery->get()->groupBy('deal_stage_id');

        $stageTotals = $stages->mapWithKeys(fn ($stage) => [
            $stage->id => [
                'count' => ($deals[$stage->id] ?? collect())->count(),
                'value' => ($deals[$stage->id] ?? collect())->sum('value'),
            ],
        ]);

        return Inertia::render('Deals/Index', [
            'stages' => $stages,
            'dealsByStage' => $deals,
            'stageTotals' => $stageTotals,
            'filters' => $request->only(['owner_id', 'expected_from', 'expected_to', 'min_value']),
            'owners' => User::where('tenant_id', $request->user()->tenant_id)->get(['id', 'name']),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Deal::class);

        return Inertia::render('Deals/Create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Deal::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'entity_id' => 'nullable|exists:entities,id',
            'person_id' => 'nullable|exists:people,id',
            'deal_stage_id' => 'required|exists:deal_stages,id',
            'owner_id' => 'required|exists:users,id',
            'value' => 'nullable|numeric|min:0',
            'probability' => 'nullable|integer|min:0|max:100',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $validated['owner_id'] = $validated['owner_id'] ?? $request->user()->id;
        $validated['value'] = $validated['value'] ?? 0;

        $deal = Deal::create($validated);

        return redirect()->route('deals.show', $deal)->with('success', 'Negócio criado.');
    }

    public function show(Deal $deal, DealTimelineService $timeline, DealProposalService $proposals): Response
    {
        $this->authorize('view', $deal);

        $deal->load([
            'entity',
            'person',
            'stage',
            'owner',
            'products',
            'proposals.uploader',
            'followUp.emails',
            'activities' => fn ($q) => $q->with('user')->latest(),
        ]);

        $latestProposal = $deal->proposals->sortByDesc('created_at')->first();
        $clientEmail = $deal->person?->email ?? $deal->entity?->email;

        return Inertia::render('Deals/Show', [
            'deal' => $deal,
            'stages' => DealStage::orderBy('sort_order')->get(),
            'activityTypes' => ['call', 'meeting', 'task', 'note'],
            'timeline' => $timeline->forDeal($deal),
            'activeFollowUp' => $deal->activeFollowUp(),
            'latestProposal' => $latestProposal,
            'defaultProposalEmail' => [
                'to' => $clientEmail,
                'subject' => 'Proposta comercial — '.$deal->title,
                'body' => $proposals->defaultEmailBody($deal),
            ],
        ]);
    }

    public function edit(Deal $deal): Response
    {
        $this->authorize('update', $deal);

        return Inertia::render('Deals/Edit', [
            'deal' => $deal->load(['entity', 'person', 'stage']),
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);

        $deal->update([
            ...$request->validate([
                'title' => 'required|string|max:255',
                'entity_id' => 'nullable|exists:entities,id',
                'person_id' => 'nullable|exists:people,id',
                'deal_stage_id' => 'required|exists:deal_stages,id',
                'owner_id' => 'required|exists:users,id',
                'value' => 'nullable|numeric|min:0',
                'probability' => 'nullable|integer|min:0|max:100',
                'expected_close_date' => 'nullable|date',
                'description' => 'nullable|string',
            ]),
            'last_activity_at' => now(),
        ]);

        return redirect()->route('deals.show', $deal)->with('success', 'Negócio atualizado.');
    }

    public function updateStage(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);

        $deal->update($request->validate([
            'deal_stage_id' => 'required|exists:deal_stages,id',
        ]));

        $deal->update(['last_activity_at' => now()]);

        return back()->with('success', 'Etapa atualizada.');
    }

    public function destroy(Deal $deal): RedirectResponse
    {
        $this->authorize('delete', $deal);

        $deal->delete();

        return redirect()->route('deals.index')->with('success', 'Negócio removido.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
            'people' => Person::orderBy('name')->get(['id', 'name', 'entity_id']),
            'stages' => DealStage::orderBy('sort_order')->get(),
            'owners' => User::where('tenant_id', auth()->user()->tenant_id)->get(['id', 'name']),
        ];
    }
}
