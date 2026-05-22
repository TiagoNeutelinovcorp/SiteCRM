<?php

namespace App\Http\Controllers;

use App\Models\AiSuggestion;
use App\Services\AiAgentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AiSuggestionController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Ai/Index', [
            'suggestions' => AiSuggestion::with('deal')
                ->where('user_id', $request->user()->id)
                ->whereIn('status', ['pending', 'deferred'])
                ->orderByDesc('suggested_at')
                ->get(),
        ]);
    }

    public function accept(AiSuggestion $aiSuggestion, AiAgentService $agent): RedirectResponse
    {
        abort_unless($aiSuggestion->user_id === auth()->id(), 403);
        $agent->accept($aiSuggestion);

        return back()->with('success', 'Sugestão aceite e ação criada.');
    }

    public function defer(AiSuggestion $aiSuggestion): RedirectResponse
    {
        abort_unless($aiSuggestion->user_id === auth()->id(), 403);
        $aiSuggestion->update(['status' => 'deferred', 'acted_at' => now()]);

        return back()->with('success', 'Sugestão adiada.');
    }

    public function archive(AiSuggestion $aiSuggestion): RedirectResponse
    {
        abort_unless($aiSuggestion->user_id === auth()->id(), 403);
        $aiSuggestion->update(['status' => 'archived', 'acted_at' => now()]);

        return back()->with('success', 'Sugestão arquivada.');
    }
}
