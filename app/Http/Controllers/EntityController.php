<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EntityController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Entity::class);

        $entities = Entity::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('vat', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->withCount(['people', 'deals'])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Entities/Index', [
            'entities' => $entities,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Entity::class);

        return Inertia::render('Entities/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Entity::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vat' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,prospect',
        ]);

        Entity::create($validated);

        return redirect()->route('entities.index')->with('success', 'Entidade criada com sucesso.');
    }

    public function show(Entity $entity): Response
    {
        $this->authorize('view', $entity);

        $entity->load([
            'people' => fn ($q) => $q->orderBy('name'),
            'deals' => fn ($q) => $q->with('stage', 'owner')->latest()->limit(20),
        ]);

        return Inertia::render('Entities/Show', [
            'entity' => $entity,
        ]);
    }

    public function edit(Entity $entity): Response
    {
        $this->authorize('update', $entity);

        return Inertia::render('Entities/Edit', [
            'entity' => $entity,
        ]);
    }

    public function update(Request $request, Entity $entity): RedirectResponse
    {
        $this->authorize('update', $entity);

        $entity->update($request->validate([
            'name' => 'required|string|max:255',
            'vat' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,prospect',
        ]));

        return redirect()->route('entities.show', $entity)->with('success', 'Entidade atualizada.');
    }

    public function destroy(Entity $entity): RedirectResponse
    {
        $this->authorize('delete', $entity);

        $entity->delete();

        return redirect()->route('entities.index')->with('success', 'Entidade removida.');
    }
}
