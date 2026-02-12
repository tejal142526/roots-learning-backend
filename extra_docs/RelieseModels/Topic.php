<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Topic
 * 
 * @property int $id
 * @property string $name
 * @property string|null $email_template
 * @property string $internal_email_subject
 * @property string $requestor_email_subject
 * @property string $from_email
 * @property string|null $from_email_password
 * @property string $internal_to_email
 * @property string|null $internal_cc_email
 * @property string|null $internal_bcc_email
 * @property string|null $requestor_cc_email
 * @property string|null $requestor_bcc_email
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Topic extends Model
{
	protected $table = 'topics';

	protected $hidden = [
		'from_email_password'
	];

	protected $fillable = [
		'name',
		'email_template',
		'internal_email_subject',
		'requestor_email_subject',
		'from_email',
		'from_email_password',
		'internal_to_email',
		'internal_cc_email',
		'internal_bcc_email',
		'requestor_cc_email',
		'requestor_bcc_email'
	];
}
