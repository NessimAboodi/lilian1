<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Rayon
 * 
 * @property int $id
 * @property string|null $libelle
 * 
 * @property Collection|Exemplaire[] $exemplaires
 *
 * @package App\Models
 */
class Rayon extends Model
{
	protected $table = 'rayon';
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
		return $this->hasMany(Exemplaire::class, 'idRayon');
	}
}
