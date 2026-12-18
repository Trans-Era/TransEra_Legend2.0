<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Formulaire d'inscription.
     */
    public function create(): View
    {
        return view('auth.register.index');
    }

    /**
     * Création du compte. Le mot de passe est haché par le cast "hashed"
     * du modèle User. La date d'acceptation des CGU est conservée.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
        ]);

        $user->forceFill(['cgu_accepted_at' => now()])->save();

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Votre compte a été créé avec succès !');
    }
}
