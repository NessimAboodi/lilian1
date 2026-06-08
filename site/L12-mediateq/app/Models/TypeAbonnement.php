<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeAbonnement extends Model
{
    use HasFactory;

    protected $table = 'typeAbonnement'; // Nom de la table en base de données
    protected $primaryKey = 'id'; // Clé primaire

    protected $fillable = [
        'libelle',
        'duree_pret_semaines',
        'max_documents',
    ];

    // Relation avec les abonnements
    public function abonnements()
    {
        return $this->hasMany(Abonnement::class, 'idTypeAbonnement', 'id');
    }
}
