<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Nomination
 * 
 * @property int $id
 * @property string $name
 * @property string $organization
 * @property string $emails
 * @property int|null $article_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Article|null $article
 *
 * @package App\Models
 */
class Nomination extends Model
{
	use SoftDeletes;
	protected $table = 'nominations';

	protected $casts = [
		'article_id' => 'int'
	];

	protected $fillable = [
		'name',
		'organization',
		'emails',
		'article_id'
	];

	public function article()
	{
		return $this->belongsTo(Article::class);
	}
}
