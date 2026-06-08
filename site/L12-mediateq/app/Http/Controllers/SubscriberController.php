<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function register()
    {
        return view('register-subscriber');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'idUser' => ['required', 'int', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'adresse' => ['required', 'string', 'max:255'],
            'dateNaissance' => ['required', 'date'],
            'dateFin' => ['required', 'datetime'],
            'typeAbonnement' => ['required', 'string', 'max:255'],

            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Abonnement::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $currentUser = Auth::user()->name;
        // Vérifier si l'utilisateur existe et si le mot de passe est correct tempo
        if ($currentUser && Hash::check($request->password, $currentUser->password)) {

            $user = Abonnement::create([
                'nom' => $request->name,
                'prenom' => $request->surname,
                'adresse' => $request->adresse,
                'dateNaissance' => $request->dateNaissance,
                'idUser' => $request->idUser,
                'email' => $request->email,
                'typeAbonnement' => $request->typeAbonnement,
                'dateDebut' => now(),
                'DateFin' => $request->dateFin,

            ]);

            event(new Registered($user));
        } else {
            // Le mot de passe est incorrect ou l'utilisateur n'existe pas
            return back()->withErrors([
                'email' => 'Les informations d\'identification ne correspondent pas.',
            ]);
        }

        Auth::login($user);

        return redirect(route('catalogue.index'));
    }
}
