<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\UpdatePasswordRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Page "Mon compte".
     */
    public function edit(): View
    {
        return view('dashboard.account.index');
    }

    /**
     * Mise à jour du profil : seuls les champs validés sont enregistrés.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('account.edit')->with('status', 'Profil mis à jour avec succès !');
    }

    /**
     * Changement de mot de passe : le mot de passe actuel est exigé, puis la
     * session est régénérée.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        $request->session()->regenerate();

        return redirect()->route('account.edit')->with('status', 'Mot de passe modifié avec succès !');
    }
}
