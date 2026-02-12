<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class PageContent
 * 
 * @property int $id
 * @property string|null $type
 * @property string|null $title
 * @property string|null $image
 * @property string|null $image_size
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
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class PageContent extends Model
{
	use SoftDeletes;
	protected $table = 'page_contents';

	protected $fillable = [
		'type',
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
		'status'
	];
}
