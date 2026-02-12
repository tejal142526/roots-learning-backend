<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Submission
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $last_name
 * @property string|null $mobile
 * @property string|null $email
 * @property string|null $organization
 * @property string|null $any_query
 * @property int $type
 * @property int $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Submission extends Model
{
	protected $table = 'submissions';

	protected $casts = [
		'type' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'name',
		'last_name',
		'mobile',
		'email',
		'organization',
		'any_query',
		'type',
		'status'
	];
}
