<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class EventGallery
 * 
 * @property int $id
 * @property string|null $title
 * @property string|null $image
 * @property int|null $image_size
 * @property string|null $meta_title
 * @property string|null $meta_keywords
 * @property string|null $meta_description
 * @property string|null $focus_phrase
 * @property string|null $phrase_synonyms
 * @property string|null $canonical_url
 * @property string|null $schema
 * @property string|null $seo_image_name
 * @property string|null $seo_alt_text
 * @property string|null $seo_image_title
 * @property int|null $user_id
 * @property int $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 *
 * @package App\Models
 */
class EventGallery extends Model
{
	use SoftDeletes;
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
		'meta_title',
		'meta_keywords',
		'meta_description',
		'focus_phrase',
		'phrase_synonyms',
		'canonical_url',
		'schema',
		'seo_image_name',
		'seo_alt_text',
		'seo_image_title',
		'user_id',
		'status'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
