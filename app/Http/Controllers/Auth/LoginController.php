<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Formulaire de connexion.
     */
    public function create(): View
    {
        return view('auth.login.index');
    }

    /**
     * Connexion : limitation des tentatives dans LoginRequest, puis nouvel
     * identifiant de session pour empêcher la fixation de session.
     * Envoyée en arrière-plan (page de connexion animée), la réponse est en JSON :
     * l'adresse où aller, ou les erreurs (422) renvoyées par la validation.
     */
    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $redirect = redirect()->intended(route('dashboard'));

        return $request->expectsJson()
            ? response()->json(['redirect' => $redirect->getTargetUrl()])
            : $redirect;
    }

    /**
     * Déconnexion : la session et le jeton CSRF sont invalidés.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.index');
    }
}
