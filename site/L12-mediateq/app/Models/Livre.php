<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Livre
 * 
 * @property int $idDocument
 * @property string|null $ISBN
 * @property string|null $auteur
 * @property string|null $collection
 * 
 * @property Document $document
 *
 * @package App\Models
 */
class Livre extends Model
{
	protected $table = 'livre';
	protected $primaryKey = 'idDocument';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idDocument' => 'int'
	];

	protected $fillable = [
		'ISBN',
		'auteur',
		'collection'
	];

	public function document()
	{
		return $this->belongsTo(Document::class, 'idDocument');
	}
}
