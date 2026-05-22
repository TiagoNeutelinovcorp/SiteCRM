<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use App\Models\Deal;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarEventController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', CalendarEvent::class);

        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->endOfMonth()->toDateString());

        $events = CalendarEvent::query()
            ->with(['owner:id,name', 'eventable'])
            ->whereBetween('start_at', [$start, $end.' 23:59:59'])
            ->orderBy('start_at')
            ->get()
            ->map(fn (CalendarEvent $event) => [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->start_at->toIso8601String(),
                'end' => $event->end_at?->toIso8601String(),
                'type' => $event->type,
                'location' => $event->location,
                'description' => $event->description,
                'owner' => $event->owner,
                'eventable_type' => $event->eventable_type,
                'eventable_id' => $event->eventable_id,
            ]);

        return Inertia::render('Calendar/Index', [
            'events' => $events,
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
            'people' => Person::orderBy('name')->get(['id', 'name']),
            'deals' => Deal::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', CalendarEvent::class);

        $validated = $this->validateEvent($request);
        $validated['owner_id'] = $request->user()->id;

        CalendarEvent::create($validated);

        return back()->with('success', 'Evento criado.');
    }

    public function update(Request $request, CalendarEvent $calendarEvent): RedirectResponse
    {
        $this->authorize('update', $calendarEvent);

        $calendarEvent->update($this->validateEvent($request));

        return back()->with('success', 'Evento atualizado.');
    }

    public function destroy(CalendarEvent $calendarEvent): RedirectResponse
    {
        $this->authorize('delete', $calendarEvent);

        $calendarEvent->delete();

        return back()->with('success', 'Evento removido.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:meeting,task,call',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
            'location' => 'nullable|string|max:255',
            'link_type' => 'nullable|in:entity,person,deal',
            'link_id' => 'nullable|integer',
        ]);

        if (! empty($data['link_type']) && ! empty($data['link_id'])) {
            $data['eventable_type'] = match ($data['link_type']) {
                'entity' => Entity::class,
                'person' => Person::class,
                'deal' => Deal::class,
            };
            $data['eventable_id'] = $data['link_id'];
        }

        unset($data['link_type'], $data['link_id']);

        return $data;
    }
}
