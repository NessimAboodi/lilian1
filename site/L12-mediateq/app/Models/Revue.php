<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Revue
 * 
 * @property int $id
 * @property string $titre
 * @property string|null $empruntable
 * @property string|null $periodicite
 * @property int|null $delai_miseadispo
 * @property Carbon|null $dateFinAbonnement
 * @property int $idDescripteur
 * @property int $idPublic
 * 
 * @property Public $public
 * @property Descripteur $descripteur
 * @property Collection|Parution[] $parutions
 *
 * @package App\Models
 */
class Revue extends Model
{
	protected $table = 'revue';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'delai_miseadispo' => 'int',
		'dateFinAbonnement' => 'datetime',
		'idDescripteur' => 'int',
		'idPublic' => 'int'
	];

	protected $fillable = [
		'titre',
		'empruntable',
		'periodicite',
		'delai_miseadispo',
		'dateFinAbonnement',
		'idDescripteur',
		'idPublic'
	];

	public function public()
	{
		return $this->belongsTo(TypePublic::class, 'idPublic');
	}

	public function descripteur()
	{
		return $this->belongsTo(Descripteur::class, 'idDescripteur');
	}

	public function parutions()
	{
		return $this->hasMany(Parution::class, 'idRevue');
	}
}
