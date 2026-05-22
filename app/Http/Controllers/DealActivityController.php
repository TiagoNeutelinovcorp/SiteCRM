<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DealActivityController extends Controller
{
    public function store(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);

        $validated = $request->validate([
            'type' => 'required|in:call,meeting,task,note',
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
        ]);

        DealActivity::create([
            ...$validated,
            'deal_id' => $deal->id,
            'user_id' => $request->user()->id,
        ]);

        $deal->update(['last_activity_at' => now()]);

        return back()->with('success', 'Atividade registada.');
    }
}
