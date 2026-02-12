<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Article
 * 
 * @property int $id
 * @property string $title
 * @property string|null $slug
 * @property string|null $image
 * @property int|null $image_size
 * @property string|null $video_thumbnail
 * @property string|null $video_thumbnail_size
 * @property string|null $video_url
 * @property string|null $meta_title
 * @property string|null $meta_tags
 * @property string|null $meta_description
 * @property string|null $focus_phrase
 * @property string|null $phrase_synonyms
 * @property string|null $canonical_url
 * @property string|null $schema
 * @property string|null $seo_image_name
 * @property string|null $seo_alt_text
 * @property string|null $seo_image_title
 * @property string|null $session_outcome
 * @property Carbon|null $start_date
 * @property string|null $start_time
 * @property Carbon|null $end_date
 * @property string|null $end_time
 * @property int $type
 * @property int|null $user_id
 * @property int $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Collection|ArticleAboutUsMapping[] $article_about_us_mappings
 * @property Collection|ArticleContent[] $article_contents
 * @property Collection|Resource[] $resources
 * @property Collection|Tag[] $tags
 * @property Collection|EventRegister[] $event_registers
 * @property Collection|Nomination[] $nominations
 *
 * @package App\Models
 */
class Article extends Model
{
	protected $table = 'articles';

	protected $casts = [
		'image_size' => 'int',
		'start_date' => 'datetime',
		'end_date' => 'datetime',
		'type' => 'int',
		'user_id' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'title',
		'slug',
		'image',
		'image_size',
		'video_thumbnail',
		'video_thumbnail_size',
		'video_url',
		'meta_title',
		'meta_tags',
		'meta_description',
		'focus_phrase',
		'phrase_synonyms',
		'canonical_url',
		'schema',
		'seo_image_name',
		'seo_alt_text',
		'seo_image_title',
		'session_outcome',
		'start_date',
		'start_time',
		'end_date',
		'end_time',
		'type',
		'user_id',
		'status'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function articleAboutUsMappings()
	{
		return $this->hasMany(ArticleAboutUsMapping::class);
	}

	public function article_contents()
	{
		return $this->hasMany(ArticleContent::class);
	}

	public function resources()
	{
		return $this->belongsToMany(Resource::class, 'article_resources_mapping')
					->withPivot('id')
					->withTimestamps();
	}

	public function tags()
	{
		return $this->belongsToMany(Tag::class, 'article_tags_mapping')
					->withPivot('id')
					->withTimestamps();
	}

	public function event_registers()
	{
		return $this->hasMany(EventRegister::class);
	}

	public function nominations()
	{
		return $this->hasMany(Nomination::class);
	}
}
