<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etat
 * 
 * @property int $id
 * @property string|null $libelle
 * 
 * @property Collection|Exemplaire[] $exemplaires
 * @property Collection|Parution[] $parutions
 *
 * @package App\Models
 */
class Etat extends Model
{
	protected $table = 'etat';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'libelle'
	];

	public function exemplaires()
	{
		return $this->hasMany(Exemplaire::class, 'idEtat');
	}

	public function parutions()
	{
		return $this->hasMany(Parution::class, 'idEtat');
	}
}
