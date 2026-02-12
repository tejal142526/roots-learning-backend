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
 * Class SkillsQuestion
 * 
 * @property int $id
 * @property string $questions
 * @property int|null $skills_id
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property SkillsMaster|null $skills_master
 * @property Collection|QuestionAnswerMapping[] $question_answer_mappings
 *
 * @package App\Models
 */
class SkillsQuestion extends Model
{
	use SoftDeletes;
	protected $table = 'skills_questions';

	protected $casts = [
		'skills_id' => 'int'
	];

	protected $fillable = [
		'questions',
		'skills_id',
		'status'
	];

	public function skills_master()
	{
		return $this->belongsTo(SkillsMaster::class, 'skills_id');
	}

	public function question_answer_mappings()
	{
		return $this->hasMany(QuestionAnswerMapping::class, 'skills_questions_id');
	}
}
