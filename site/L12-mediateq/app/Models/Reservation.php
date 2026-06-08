<?php

// app/Models/Reservation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'id';

    protected $fillable = [
        'idAbonne',
        'idDocument',
        'numero',
        'dateReservation',
    ];

    // Relation avec l'exemplaire
    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class, ['idDocument', 'numero'], ['idDocument', 'numero']);
    }
}
