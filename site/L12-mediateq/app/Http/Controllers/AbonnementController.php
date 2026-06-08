<?php

namespace App\Http\Controllers;

use App\Models\Abonnement;
use App\Models\TypeAbonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AbonnementController extends Controller
{
    /**
     * Affiche le formulaire d'inscription pour un abonnement.
     */
    public function create()
    {
        $typeAbonnements = TypeAbonnement::all();
        return view('abonnements.create', compact('typeAbonnements'));
    }

    /**
     * Traite la soumission du formulaire et crée un abonnement.
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validator = Validator::make($request->all(), [
            'idUser' => 'required|exists:users,id',
            'type_abonnement_id' => 'required|exists:typeAbonnement,id',
            'dateFin' => 'required|date|after:now',
            'libelle' => 'required|string',
        ], [
            'type_abonnement_id.exists' => 'Le type d\'abonnement sélectionné n\'existe pas.',
            'dateFin.after' => 'La date de fin doit être postérieure à la date actuelle.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Vérification supplémentaire : le libellé correspond bien au type d'abonnement sélectionné
        $typeAbonnement = TypeAbonnement::findOrFail($request->type_abonnement_id);
        if ($typeAbonnement->libelle !== $request->libelle) {
            return redirect()->back()
                ->withErrors(['libelle' => 'Le libellé ne correspond pas au type d\'abonnement sélectionné.'])
                ->withInput();
        }

        // Création de l'abonnement
        $abonnement = new Abonnement();
        $abonnement->idUser = $request->idUser;
        $abonnement->idTypeAbonnement = $request->type_abonnement_id;
        $abonnement->dateDebut = now(); // Date de début = maintenant
        $abonnement->dateFin = $request->dateFin;
        $abonnement->save();

        return redirect()->route('profile.edit')->with('status', 'Abonnement Crée');
    }
}
