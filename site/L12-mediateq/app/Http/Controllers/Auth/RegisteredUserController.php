<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nom' => $request->name,
            'prenom' => $request->prenom,
            'adresse' => $request->adresse,
            'date_naissance' => $request->date_naissance,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'carte_perdue' => 0
        ]);

        // Abonnement::create([
        //     'IdUser' => $user->id, // Clé étrangère vers l'utilisateur
        //     'idTypeAbonnement' => 2, // ID du type "Adulte" (vérifié dans ta base)
        //     'dateDebut' => now(),
        //     'dateFin' => now()->addYear(), // Abonnement valable 1 an
        // ]);


        event(new Registered($user));

        Auth::login($user);

        return redirect(route('catalogue.index'));
    }
}
