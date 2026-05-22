<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Services\DealFollowUpService;
use Illuminate\Http\RedirectResponse;

class DealFollowUpController extends Controller
{
    public function cancel(Deal $deal, DealFollowUpService $service): RedirectResponse
    {
        $this->authorize('update', $deal);
        $service->cancelForDeal($deal, auth()->user(), 'manual');

        return back()->with('success', 'Follow-up automático cancelado.');
    }
}
