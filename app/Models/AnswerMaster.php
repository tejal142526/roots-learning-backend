<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class AnswerMaster
 * 
 * @property int $id
 * @property string $answers
 * @property float $score
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|QuestionAnswerMapping[] $question_answer_mappings
 *
 * @package App\Models
 */
class AnswerMaster extends Model
{
	use SoftDeletes;
	protected $table = 'answer_masters';

	protected $casts = [
		'score' => 'float'
	];

	protected $fillable = [
		'answers',
		'score',
		'status'
	];

	public function question_answer_mappings()
	{
		return $this->hasMany(QuestionAnswerMapping::class, 'answer_masters_id');
	}
}
