<?php

namespace App\Http\Controllers;

use App\Models\AiSuggestion;
use App\Models\CalendarEvent;
use App\Models\Deal;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'entities' => Entity::count(),
                'people' => Person::count(),
                'deals' => Deal::count(),
                'deals_value' => Deal::sum('value'),
                'events_today' => CalendarEvent::whereDate('start_at', today())->count(),
            ],
            'recentDeals' => Deal::with(['stage', 'entity', 'owner'])
                ->latest()
                ->limit(5)
                ->get(),
            'upcomingEvents' => CalendarEvent::with('owner')
                ->where('start_at', '>=', now())
                ->orderBy('start_at')
                ->limit(5)
                ->get(),
            'pendingAiSuggestions' => AiSuggestion::where('user_id', $request->user()->id)
                ->where('status', 'pending')
                ->count(),
        ]);
    }
}
