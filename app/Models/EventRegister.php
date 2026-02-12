<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class EventRegister
 * 
 * @property int $id
 * @property string $fname
 * @property string $lname
 * @property string $email
 * @property string|null $mobile
 * @property int|null $organization_name
 * @property int|null $organization_id
 * @property int|null $article_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Article|null $article
 * @property Organization|null $organization
 *
 * @package App\Models
 */
class EventRegister extends Model
{
	use SoftDeletes;
	protected $table = 'event_registers';

	protected $casts = [
		'organization_id' => 'int',
		'article_id' => 'int'
	];

	protected $fillable = [
		'fname',
		'lname',
		'email',
		'mobile',
		'organization_name',
		'organization_id',
		'article_id'
	];

	public function article()
	{
		return $this->belongsTo(Article::class, 'article_id');
	}

	public function organization()
	{
		return $this->belongsTo(Organization::class, 'organization_id');
	}
}
