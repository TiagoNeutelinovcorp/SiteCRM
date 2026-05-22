<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealProposal;
use App\Services\DealProposalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DealProposalController extends Controller
{
    public function store(Request $request, Deal $deal, DealProposalService $service): RedirectResponse
    {
        $this->authorize('update', $deal);

        $request->validate(['file' => 'required|file|max:10240']);

        $service->store($deal, $request->file('file'), $request->user());

        return back()->with('success', 'Proposta carregada.');
    }

    public function send(Request $request, Deal $deal, DealProposal $proposal, DealProposalService $service): RedirectResponse
    {
        $this->authorize('update', $deal);

        $validated = $request->validate([
            'to_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $service->send($deal, $proposal, $request->user(), $validated['to_email'], $validated['subject'], $validated['body']);

        return back()->with('success', 'Proposta enviada por email com sucesso.');
    }
}
