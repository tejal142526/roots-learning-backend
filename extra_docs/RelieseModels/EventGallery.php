<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EventGallery
 * 
 * @property int $id
 * @property string|null $title
 * @property string|null $image
 * @property int|null $image_size
 * @property int|null $user_id
 * @property int $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 *
 * @package App\Models
 */
class EventGallery extends Model
{
	protected $table = 'event_gallery';

	protected $casts = [
		'image_size' => 'int',
		'user_id' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'title',
		'image',
		'image_size',
		'user_id',
		'status'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
