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
 * Class SkillsMaster
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|QuestionAnswerMapping[] $question_answer_mappings
 * @property Collection|SkillsQuestion[] $skills_questions
 *
 * @package App\Models
 */
class SkillsMaster extends Model
{
	use SoftDeletes;
	protected $table = 'skills_masters';

	protected $fillable = [
		'name',
		'status'
	];

	public function question_answer_mappings()
	{
		return $this->hasMany(QuestionAnswerMapping::class, 'skills_id');
	}

	public function skills_questions()
	{
		return $this->hasMany(SkillsQuestion::class, 'skills_id','id');
	}
}
