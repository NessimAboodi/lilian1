<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Exemplaire
 * 
 * @property int $idDocument
 * @property int $numero
 * @property Carbon|null $dateAchat
 * @property int $idRayon
 * @property int $idEtat
 * 
 * @property Document $document
 * @property Rayon $rayon
 * @property Etat $etat
 *
 * @package App\Models
 */
class Exemplaire extends Model
{
	protected $table = 'exemplaire';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idDocument' => 'int',
		'numero' => 'int',
		'dateAchat' => 'datetime',
		'idRayon' => 'int',
		'idEtat' => 'int'
	];

	protected $fillable = [
		'dateAchat',
		'idRayon',
		'idEtat'
	];

	public function document()
	{
		return $this->belongsTo(Document::class, 'idDocument');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'idExemplaire', 'id');
	}

	public function rayon()
	{
		return $this->belongsTo(Rayon::class, 'idRayon');
	}

	public function etat()
	{
		return $this->belongsTo(Etat::class, 'idEtat');
	}

	public function estReserveParAutre($idAbonne)
	{
		return $this->reservations()
			->where('idAbonne', '!=', $idAbonne)
			->where('dateFin', '>=', now())
			->exists();
	}
}
