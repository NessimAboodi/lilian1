<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Dvd
 * 
 * @property int $idDocument
 * @property string|null $synopsis
 * @property string|null $réalisateur
 * @property int|null $duree
 * 
 * @property Document $document
 *
 * @package App\Models
 */
class Dvd extends Model
{
	protected $table = 'dvd';
	protected $primaryKey = 'idDocument';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idDocument' => 'int',
		'duree' => 'int'
	];

	protected $fillable = [
		'synopsis',
		'réalisateur',
		'duree'
	];

	public function document()
	{
		return $this->belongsTo(Document::class, 'idDocument');
	}
}
