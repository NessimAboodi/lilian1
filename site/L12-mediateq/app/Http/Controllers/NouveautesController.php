<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Models\Livre;
use App\Models\Revue;

class NouveautesController extends Controller
{
    /**
     * Affiche les nouveautés (documents / parutions des 300 derniers jours).
     */
    public function index()
    {
        $nbjours = 300;

        $livres = Livre::whereHas('document.exemplaires', function ($q) use ($nbjours) {
            $q->where('dateAchat', '>', now()->subDays($nbjours));
        })->with(['document.exemplaires.rayon'])->get();

        $dvds = Dvd::whereHas('document.exemplaires', function ($q) use ($nbjours) {
            $q->where('dateAchat', '>', now()->subDays($nbjours));
        })->with(['document.exemplaires.rayon'])->get();

        $revues = Revue::whereHas('parutions', function ($q) use ($nbjours) {
            $q->where('dateParution', '>', now()->subDays($nbjours));
        })->with('parutions')->get();

        return view('nouveautes.index', compact('livres', 'dvds', 'revues'));
    }
}
