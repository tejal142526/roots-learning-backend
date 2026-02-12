<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdmissionEnquiry
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $emailid
 * @property string|null $mobile
 * @property string|null $sendotp
 * @property bool|null $verification_status
 * @property string|null $qualification
 * @property string|null $experience
 * @property string|null $state
 * @property string|null $city
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class AdmissionEnquiry extends Model
{
	protected $table = 'admission_enquiry';

	protected $casts = [
		'verification_status' => 'bool'
	];

	protected $fillable = [
		'name',
		'emailid',
		'mobile',
		'sendotp',
		'verification_status',
		'qualification',
		'experience',
		'state',
		'city'
	];
}
