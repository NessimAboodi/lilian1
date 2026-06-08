<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Document
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $image
 * @property int|null $commandeEnCours
 * @property int $idPublic
 * 
 * @property Public $public
 * @property Collection|Commande[] $commandes
 * @property Dvd|null $dvd
 * @property Collection|EstDecritPar2[] $est_decrit_par2s
 * @property Collection|Exemplaire[] $exemplaires
 * @property Livre|null $livre
 *
 * @package App\Models
 */
class Document extends Model
{
	protected $table = 'document';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'commandeEnCours' => 'int',
		'idPublic' => 'int'
	];

	protected $fillable = [
		'titre',
		'image',
		'commandeEnCours',
		'idPublic'
	];

	public function public()
	{
		return $this->belongsTo(TypePublic::class, 'idPublic');
	}

	public function commandes()
	{
		return $this->hasMany(Commande::class, 'idDocument');
	}

	public function dvd()
	{
		return $this->hasOne(Dvd::class, 'idDocument');
	}

	public function est_decrit_par2s()
	{
		return $this->hasMany(EstDecritPar::class, 'idDocument');
	}

	public function exemplaires()
	{
		return $this->hasMany(Exemplaire::class, 'idDocument');
	}

	public function livre()
	{
		return $this->hasOne(Livre::class, 'idDocument');
	}
}
