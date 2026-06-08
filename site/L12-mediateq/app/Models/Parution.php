<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Parution
 * 
 * @property int $idRevue
 * @property int $numero
 * @property Carbon|null $dateParution
 * @property string|null $photo
 * @property int $idEtat
 * 
 * @property Revue $revue
 * @property Etat $etat
 *
 * @package App\Models
 */
class Parution extends Model
{
	protected $table = 'parution';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idRevue' => 'int',
		'numero' => 'int',
		'dateParution' => 'datetime',
		'idEtat' => 'int'
	];

	protected $fillable = [
		'dateParution',
		'photo',
		'idEtat'
	];

	public function revue()
	{
		return $this->belongsTo(Revue::class, 'idRevue');
	}

	public function etat()
	{
		return $this->belongsTo(Etat::class, 'idEtat');
	}
}
