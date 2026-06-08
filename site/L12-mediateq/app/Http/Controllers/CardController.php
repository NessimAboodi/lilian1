<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CardController extends Controller
{
    public function declareLost(Request $request)
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();

        // Mettre à jour le champ carte_perdue
        $user->update([
            'carte_perdue' => true,
        ]);

        // Rediriger avec un message de succès
        return Redirect::route('profile.edit')->with('status', 'card-updated');
    }

    public function declareFound(Request $request)
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();

        // Mettre à jour le champ carte_perdue
        $user->update([
            'carte_perdue' => null,
        ]);

        // Rediriger avec un message de succès
        return Redirect::route('profile.edit')->with('status', 'card-updated');
    }
}
