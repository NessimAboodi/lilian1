<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Models\Livre;
use App\Models\Revue;
use Illuminate\Http\Request;

class RechercheController extends Controller
{
    /**
     * Affiche le formulaire de recherche simple (accueil du catalogue).
     */
    public function index()
    {
        return view('recherche.simple');
    }

    /**
     * Traite la recherche simple et retourne les résultats.
     * Recherche dans les titres des livres, dvds et revues.
     */
    public function search(Request $request)
    {
        $texte   = $request->input('searchText', '');
        $typeDoc = $request->input('searchType', 'tout');

        $livres = collect();
        $dvds   = collect();
        $revues  = collect();

        switch ($typeDoc) {
            case 'livre':
                $recherche = 'Recherche des livres contenant "' . $texte . '"';
                $livres = Livre::whereHas('document', function ($q) use ($texte) {
                    $q->where('titre', 'like', '%' . $texte . '%');
                })->with(['document.exemplaires.rayon'])->get();
                break;

            case 'dvd':
                $recherche = 'Recherche des dvd contenant "' . $texte . '"';
                $dvds = Dvd::whereHas('document', function ($q) use ($texte) {
                    $q->where('titre', 'like', '%' . $texte . '%');
                })->with(['document.exemplaires.rayon'])->get();
                break;

            case 'revue':
                $recherche = 'Recherche des revues contenant "' . $texte . '"';
                $revues = Revue::where('titre', 'like', '%' . $texte . '%')
                    ->with('parutions')
                    ->get();
                break;

            default: // 'tout'
                $recherche = 'Recherche des livres, dvd et revues contenant "' . $texte . '"';
                $livres = Livre::whereHas('document', function ($q) use ($texte) {
                    $q->where('titre', 'like', '%' . $texte . '%');
                })->with(['document.exemplaires.rayon'])->get();

                $dvds = Dvd::whereHas('document', function ($q) use ($texte) {
                    $q->where('titre', 'like', '%' . $texte . '%');
                })->with(['document.exemplaires.rayon'])->get();

                $revues = Revue::where('titre', 'like', '%' . $texte . '%')
                    ->with('parutions')
                    ->get();
                break;
        }

        return view('recherche.resultats', compact('recherche', 'typeDoc', 'texte', 'livres', 'dvds', 'revues'));
    }
}
