<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ArticleAboutUsMapping
 * 
 * @property int $id
 * @property int|null $article_id
 * @property string|null $about_event
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Article|null $article
 *
 * @package App\Models
 */
class ArticleAboutUsMapping extends Model
{
	use SoftDeletes;
	protected $table = 'article_about_us_mappings';

	protected $casts = [
		'article_id' => 'int'
	];

	protected $fillable = [
		'article_id',
		'about_event'
	];

	public function article()
	{
		return $this->belongsTo(Article::class);
	}
}
