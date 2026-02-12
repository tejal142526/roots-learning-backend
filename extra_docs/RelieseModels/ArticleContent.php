<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ArticleContent
 * 
 * @property int $id
 * @property string $description
 * @property string|null $title
 * @property int|null $media_size
 * @property int $type
 * @property int|null $article_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Article|null $article
 *
 * @package App\Models
 */
class ArticleContent extends Model
{
	protected $table = 'article_content';

	protected $casts = [
		'media_size' => 'int',
		'type' => 'int',
		'article_id' => 'int'
	];

	protected $fillable = [
		'description',
		'title',
		'media_size',
		'type',
		'article_id'
	];

	public function article()
	{
		return $this->belongsTo(Article::class);
	}
}
