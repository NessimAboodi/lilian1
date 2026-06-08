<?
// app/Models/Emprunt.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $table = 'emprunt';
    protected $primaryKey = 'id';
    public $timestamps = false; // Si tu n'utilises pas created_at/updated_at

    protected $fillable = [
        'idAbonne',
        'idDocument',
        'numero',
        'dateDebut',
        'dateFin',
        'rendu',
        'prolongeable',
    ];

    // Relation avec l'abonnement (ou l'utilisateur)
    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class, 'idAbonne', 'idAbonnement');
    }

    // Relation avec l'exemplaire
    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class, 'idDocument', 'idDocument');
    }

    // Vérifie si l'emprunt est en retard
    public function estEnRetard()
    {
        return $this->dateFin < now() && !$this->rendu;
    }


    // Vérifie si l'emprunt peut être prolongé
    public function peutEtreProlonge()
    {
        // 1. Le document n'est pas un DVD
        if ($this->exemplaire->document->type === 'dvd') {
            return false;
        }

        // 2. L'emprunt n'est pas déjà en retard
        if ($this->estEnRetard()) {
            return false;
        }

        // 3. Le document n'est pas réservé par un autre usager
        $estReserve = \App\Models\Reservation::where('idDocument', $this->exemplaire->idDocument)
            ->where('numero', $this->exemplaire->numero) // <-- Ajoutez le numéro pour identifier l'exemplaire
            ->where('idAbonne', '!=', $this->idAbonne)
            ->where('dateReservation', '>=', now()) // ou dateFin si elle existe
            ->exists();

        if ($estReserve) {
            return false;
        }

        // 4. L'emprunt est marqué comme prolongeable
        return $this->prolongeable;
    }
}
