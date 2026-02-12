<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class HomepagePopup
 * 
 * @property int $id
 * @property string|null $url
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class HomepagePopup extends Model
{
	use SoftDeletes;
	protected $table = 'homepage_popup';

	protected $fillable = [
		'url',
		'status'
	];
}
