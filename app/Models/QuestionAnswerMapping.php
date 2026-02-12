<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class QuestionAnswerMapping
 * 
 * @property int $id
 * @property int|null $skills_id
 * @property int|null $skills_questions_id
 * @property int|null $answer_masters_id
 * @property string|null $score
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property AnswerMaster|null $answer_master
 * @property SkillsMaster|null $skills_master
 * @property SkillsQuestion|null $skills_question
 *
 * @package App\Models
 */
class QuestionAnswerMapping extends Model
{
	use SoftDeletes;
	protected $table = 'question_answer_mappings';

	protected $casts = [
		'skills_id' => 'int',
		'skills_questions_id' => 'int',
		'answer_masters_id' => 'int'
	];

	protected $fillable = [
		'skills_id',
		'skills_questions_id',
		'answer_masters_id',
		'score',
		'status'
	];

	public function answer_master()
	{
		return $this->belongsTo(AnswerMaster::class, 'answer_masters_id');
	}

	public function skills_master()
	{
		return $this->belongsTo(SkillsMaster::class, 'skills_id');
	}

	public function skills_question()
	{
		return $this->belongsTo(SkillsQuestion::class, 'skills_questions_id');
	}
}
