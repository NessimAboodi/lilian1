<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Public
 * 
 * @property int $id
 * @property string|null $libelle
 * 
 * @property Collection|Document[] $documents
 * @property Collection|Revue[] $revues
 *
 * @package App\Models
 */
class TypePublic extends Model
{
	protected $table = 'public';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'libelle'
	];

	public function documents()
	{
		return $this->hasMany(Document::class, 'idPublic');
	}

	public function revues()
	{
		return $this->hasMany(Revue::class, 'idPublic');
	}
}
