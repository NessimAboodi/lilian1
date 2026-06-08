<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
	use Notifiable;

	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'date_naissance' => 'date', // Conversion automatique en Carbon
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $fillable = [
		'nom',
		'prenom',
		'adresse',
		'date_naissance', // Garde le nom exact de la colonne en base
		'email',
		'email_verified_at',
		'password',
		'carte_perdue',
		'remember_token',
	];

	// Relation avec l'abonnement (1 utilisateur a 1 abonnement actif)
	public function abonnement()
	{
		return $this->hasOne(Abonnement::class, 'IdUser', 'id');
	}

	// Relation avec tous les abonnements (historique)
	public function abonnements()
	{
		return $this->hasMany(Abonnement::class, 'IdUser');
	}

	// Méthode pour vérifier si l'utilisateur a un abonnement actif
	public function est_abonne()
	{
		return $this->abonnements()
			->where('dateDebut', '<=', now())
			->where('dateFin', '>=', now())
			->exists();
	}
}
