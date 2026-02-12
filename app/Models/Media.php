<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Media
 * 
 * @property int $id
 * @property string $name
 * @property string $original_name
 * @property string $mime_type
 * @property int $size
 * @property string|null $models
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Media extends Model
{
	protected $table = 'medias';

	protected $casts = [
		'size' => 'int'
	];

	protected $fillable = [
		'name',
		'original_name',
		'mime_type',
		'size',
		'models'
	];
}
