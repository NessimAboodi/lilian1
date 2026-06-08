<?php

namespace App\Models;

use App\Models\Emprunt;
use App\Models\TypeAbonnement;
use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    protected $table = 'abonnement';

    protected $primaryKey = 'idAbonnement'; // Clé primaire personnalisée

    protected $fillable = [
        'IdUser',
        'idTypeAbonnement',
        'dateDebut',
        'dateFin',
    ];

    protected $casts = [
        'dateDebut' => 'datetime',
        'dateFin' => 'datetime',
    ];

    // Désactive les timestamps (car non présents dans ta table)
    public $timestamps = false;

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class, 'IdUser', 'id');
    }

    // Relation avec le type d'abonnement
    public function typeAbonnement()
    {
        return $this->belongsTo(TypeAbonnement::class, 'idTypeAbonnement', 'id');
    }

    // Relation avec les emprunts d'un abonnement
    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'idAbonnement', 'idAbonnement');
    }
}
