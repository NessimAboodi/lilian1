<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        $user = $request->user();

        // Récupérer tous les abonnements de l'utilisateur
        $abonnements = $user->abonnements()->with('typeAbonnement')->get();

        // Trouver l'abonnement actif (dateFin la plus éloignée et >= aujourd'hui)
        $abonnementActif = $abonnements
            ->filter(fn($abo) => \Carbon\Carbon::parse($abo->dateFin)->gte(now()))
            ->sortByDesc(fn($abo) => \Carbon\Carbon::parse($abo->dateFin))
            ->first();

        // Si aucun abonnement actif, prendre le dernier abonnement (même expiré)
        if (!$abonnementActif && $abonnements->isNotEmpty()) {
            $abonnementActif = $abonnements->sortByDesc('dateFin')->first();
        }

        return view('profile.edit', [
            'user' => $user,
            'abonnement' => $abonnementActif, // Passe l'abonnement actif à la vue
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }





    /**
     * Update the user's name, first name, and address.
     */
    public function updateUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'adresse' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $user->fill([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'adresse' => $validated['adresse'],
        ]);
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
