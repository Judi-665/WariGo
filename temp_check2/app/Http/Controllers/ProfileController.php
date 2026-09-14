<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function complete(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'boutique_nom' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('dashboard')->with('status', 'Profil complété avec succès.');
    }

    public function modifierMotDePasse(Request $request)
{
    $validated = $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
    ]);

    $request->user()->update([
        'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
    ]);

    return back()->with('status', 'Mot de passe modifié avec succès.');
}
}