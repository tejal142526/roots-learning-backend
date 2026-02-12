<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ArticleResourcesMapping
 * 
 * @property int $id
 * @property int|null $article_id
 * @property int|null $resource_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Article|null $article
 * @property Resource|null $resource
 *
 * @package App\Models
 */
class ArticleResourcesMapping extends Model
{
	protected $table = 'article_resources_mapping';

	protected $casts = [
		'article_id' => 'int',
		'resource_id' => 'int'
	];

	protected $fillable = [
		'article_id',
		'resource_id'
	];

	public function article()
	{
		return $this->belongsTo(Article::class);
	}

	public function resource()
	{
		return $this->belongsTo(Resource::class);
	}
}
