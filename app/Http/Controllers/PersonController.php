<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PersonController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Person::class);

        $people = Person::query()
            ->with('entity:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"))
            ->when($request->entity_id, fn ($q, $id) => $q->where('entity_id', $id))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('People/Index', [
            'people' => $people,
            'filters' => $request->only(['search', 'entity_id']),
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Person::class);

        return Inertia::render('People/Create', [
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Person::class);

        $person = Person::create($request->validate([
            'entity_id' => 'nullable|exists:entities,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]));

        return redirect()->route('people.show', $person)->with('success', 'Contacto criado.');
    }

    public function show(Person $person): Response
    {
        $this->authorize('view', $person);

        $person->load([
            'entity',
            'deals' => fn ($q) => $q->with('stage', 'owner')->latest(),
        ]);

        $events = \App\Models\CalendarEvent::query()
            ->where('eventable_type', Person::class)
            ->where('eventable_id', $person->id)
            ->orderByDesc('start_at')
            ->limit(10)
            ->get();

        return Inertia::render('People/Show', [
            'person' => $person,
            'events' => $events,
        ]);
    }

    public function edit(Person $person): Response
    {
        $this->authorize('update', $person);

        return Inertia::render('People/Edit', [
            'person' => $person,
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Person $person): RedirectResponse
    {
        $this->authorize('update', $person);

        $person->update($request->validate([
            'entity_id' => 'nullable|exists:entities,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]));

        return redirect()->route('people.show', $person)->with('success', 'Contacto atualizado.');
    }

    public function destroy(Person $person): RedirectResponse
    {
        $this->authorize('delete', $person);

        $person->delete();

        return redirect()->route('people.index')->with('success', 'Contacto removido.');
    }
}
