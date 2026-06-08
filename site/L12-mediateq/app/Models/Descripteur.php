<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Descripteur
 * 
 * @property int $id
 * @property string|null $libelle
 * 
 * @property Collection|EstDecritPar2[] $est_decrit_par2s
 * @property Collection|Revue[] $revues
 *
 * @package App\Models
 */
class Descripteur extends Model
{
	protected $table = 'descripteur';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'libelle'
	];

	public function est_decrit_par2s()
	{
		return $this->hasMany(EstDecritPar::class, 'idDescripteur');
	}

	public function revues()
	{
		return $this->hasMany(Revue::class, 'idDescripteur');
	}
}
