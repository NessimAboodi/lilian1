<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Commande
 * 
 * @property int $id
 * @property int|null $nbExemplaire
 * @property Carbon|null $dateCommande
 * @property float|null $montant
 * @property int $idDocument
 * 
 * @property Document $document
 *
 * @package App\Models
 */
class Commande extends Model
{
	protected $table = 'commande';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'nbExemplaire' => 'int',
		'dateCommande' => 'datetime',
		'montant' => 'float',
		'idDocument' => 'int'
	];

	protected $fillable = [
		'nbExemplaire',
		'dateCommande',
		'montant',
		'idDocument'
	];

	public function document()
	{
		return $this->belongsTo(Document::class, 'idDocument');
	}
}
