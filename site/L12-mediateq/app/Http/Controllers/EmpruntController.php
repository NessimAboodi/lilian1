<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Emprunt;
use App\Models\Abonnement;

class EmpruntController extends Controller
{
    public function mesEmprunts(Request $request)
    {
        $user = $request->user();

        $abonnements = $user->abonnements()->with('typeAbonnement')->get();

        $abonnementActif = $abonnements
            ->filter(fn($abo) => Carbon::parse($abo->dateFin)->gte(now()))
            ->sortByDesc(fn($abo) => Carbon::parse($abo->dateFin))
            ->first();

        $ancienAbonnement = $abonnements
            ->filter(fn($abo) => Carbon::parse($abo->dateFin)->lt(now()))
            ->sortByDesc(fn($abo) => Carbon::parse($abo->dateFin))
            ->first();

        if (!$abonnementActif && $abonnements->isNotEmpty()) {
            $abonnementActif = $abonnements->sortByDesc('dateFin')->first();
        }

        $empruntsActifs = collect();
        $empruntsAnciens = collect();

        if ($abonnementActif) {
            $empruntsActifs = $abonnementActif->emprunts()->get();
        }

        if ($ancienAbonnement) {
            $empruntsAnciens = $ancienAbonnement->emprunts()->get();
        }

        return view('emprunts.index', [
            'abonnementActif' => $abonnementActif,
            'ancienAbonnement' => $ancienAbonnement,
            'empruntsActifs' => $empruntsActifs,
            'empruntsAnciens' => $empruntsAnciens,
            'emprunts' => $empruntsActifs,
        ]);
    }

    /**
     * Prolonge les emprunts sélectionnés.
     */
    public function prolonger(Request $request)
    {
        $request->validate([
            'emprunts' => 'required|array',
            'emprunts.*' => 'exists:emprunt,id',
        ]);

        $empruntsIds = $request->input('emprunts', []);
        $emprunts = Emprunt::whereIn('id', $empruntsIds)->get();

        $dureeProlongation = 14; // Durée de prolongement en jours (à adapter selon vos règles)

        foreach ($emprunts as $emprunt) {
            if (!$emprunt->peutEtreProlonge()) {
                continue; // Ignore les emprunts non prolongeables
            }

            // Calcule la nouvelle date de fin
            $nouvelleDateFin = Carbon::parse($emprunt->dateFin)->addDays($dureeProlongation);

            // Met à jour l'emprunt
            $emprunt->update([
                'dateFin' => $nouvelleDateFin,
                'prolongeable' => false, // Désactive la possibilité de prolonger à nouveau
            ]);
        }

        return redirect()
            ->route('emprunts.mes-emprunts')
            ->with('success', 'Les emprunts sélectionnés ont été prolongés avec succès.');
    }
}
