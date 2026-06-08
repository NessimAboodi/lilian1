<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EstDecritPar2
 * 
 * @property int $idDocument
 * @property int $idDescripteur
 * 
 * @property Document $document
 * @property Descripteur $descripteur
 *
 * @package App\Models
 */
class EstDecritPar extends Model
{
	protected $table = 'est_decrit_par_2';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idDocument' => 'int',
		'idDescripteur' => 'int'
	];

	public function document()
	{
		return $this->belongsTo(Document::class, 'idDocument');
	}

	public function descripteur()
	{
		return $this->belongsTo(Descripteur::class, 'idDescripteur');
	}
}
