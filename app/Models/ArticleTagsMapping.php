<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ArticleTagsMapping
 * 
 * @property int $id
 * @property int|null $article_id
 * @property int|null $tag_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Article|null $article
 * @property Tag|null $tag
 *
 * @package App\Models
 */
class ArticleTagsMapping extends Model
{
	protected $table = 'article_tags_mapping';

	protected $casts = [
		'article_id' => 'int',
		'tag_id' => 'int'
	];

	protected $fillable = [
		'article_id',
		'tag_id'
	];

	public function article()
	{
		return $this->belongsTo(Article::class);
	}

	public function tag()
	{
		return $this->belongsTo(Tag::class);
	}
}
