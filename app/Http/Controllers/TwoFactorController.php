<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('Profile/TwoFactor', [
            'enabled' => auth()->user()->hasTwoFactorEnabled(),
        ]);
    }

    public function enable(TwoFactorService $twoFactor): Response
    {
        $data = $twoFactor->enable(auth()->user());

        return Inertia::render('Profile/TwoFactorSetup', $data);
    }

    public function confirm(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        if (! $twoFactor->confirm(auth()->user(), $request->validate(['code' => 'required|string'])['code'])) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        return redirect()->route('profile.edit')->with('success', '2FA ativado.');
    }

    public function destroy(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $request->validate(['code' => 'required|string']);
        if (! $twoFactor->verify(auth()->user(), $request->code)) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }
        $twoFactor->disable(auth()->user());

        return back()->with('success', '2FA desativado.');
    }
}
