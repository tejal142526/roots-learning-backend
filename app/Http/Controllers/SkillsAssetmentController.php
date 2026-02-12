<?php

namespace App\Http\Controllers;

use App\Models\QuestionAnswerMapping;
use Carbon\Carbon;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use App\Models\SkillsMaster;
use Illuminate\Http\Request;
use App\Models\SkillsQuestion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SkillsAssetmentController extends Controller
{
    use HelperTrait;


    public function __construct() {}



    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/

    public function index(Request $request)
    {
        $search_article = $request->input('search_article');

        $data['articles'] = SkillsMaster::when($search_article, function ($query, $search_article) {
            return $query->where('name', 'like', '%' . $search_article . '%');
        })->orderBy('id', 'desc')->paginate(10);

        return view()->first(['admin.protected.skillsassestment', 'admin.protected.skillsassestment'], $data);
    }


    /*================================================================================================
        No           : 4
        Purpose      : create form
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.skillsassestment-form', 'admin.protected.skillsassestment-form']);
    }

    /*================================================================================================
        No           : 5
        Purpose      : create form
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'skills_name' => 'required|max:100',
                'skill_questions' => 'required|max:100',
            ];

            $messages = [
                'skills_name.required' => 'assetment Name is required',
                'skills_name.max' => 'Max character allowed 100',
                'skill_questions.required' => 'Assestment Question is required',
                'skill_questions.max' => 'Max character allowed 100',

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $skillsMaster = SkillsMaster::create([
                'name' => $request->skills_name,
                'status' => 1,
            ]);

            $questions = [];
            foreach ($request->skill_questions as $question) {
                $questions[] = [
                    'skills_id' => $skillsMaster->id,
                    'questions' => $question,
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }

            SkillsQuestion::insert($questions);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Skills ' . $request->name . ' added successfully', 'redirect' => route('skillsassetment.edit', ['skillsassetment' => $skillsMaster->id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SkillsMaster  $skillsmaster
     * @return \Illuminate\Http\Response
     */
    public function show(SkillsMaster $skillsmaster)
    {
        //
    }

    /*================================================================================================
        No           : 7
        Purpose      : edit form
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function edit($id)
    {
        $data['skillsMaster'] = SkillsMaster::with('skills_questions')->findOrFail($id);
        return view()->first(['admin.protected.skillsassestment-form', 'admin.protected.skillsassestment-form'], $data);
    }

    /*================================================================================================
        No           : 8
        Purpose      : update form
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function update(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            $maxQuestions = 40;

            $questionCount = count($request->skill_questions);
            if ($questionCount > $maxQuestions) {
                return response()->json([
                    'status' => 'failed',
                    'message' => "You can only add up to {$maxQuestions} questions.",
                ]);
            }
            
            $rules = [
                'skills_id' => 'required|integer|exists:skills_masters,id',
                'skills_name' => 'required|max:100',
                'skill_questions' => 'required|array|min:1',
                'skill_questions.*.id' => 'nullable|integer|exists:skills_questions,id',
                'skill_questions.*.question' => 'required|max:255',
                'skill_questions.*.skills_id' => 'required|integer|exists:skills_masters,id',
                'skill_questions.new.question' => 'nullable|max:255'
            ];

            $messages = [
                'skills_id.required' => 'Skill ID is required.',
                'skills_id.exists' => 'Skill ID does not exist.',
                'skills_name.required' => 'Skill name is required.',
                'skills_name.max' => 'Skill name can only be up to 100 characters.',
                'skill_questions.required' => 'At least one question is required.',
                'skill_questions.*.question.required' => 'Each question text is required.',
                'skill_questions.*.question.max' => 'Each question can only be up to 255 characters.',
                'skill_questions.new.question.max' => 'New question text can only be up to 255 characters.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Validation failed. Please check the input.',
                    'errors' => $validator->errors(),
                ]);
            }
            $skillsMaster = SkillsMaster::findOrFail($request->skills_id);
            $skillsMaster->update([
                'name' => $request->skills_name,
            ]);

            $existingQuestionIds = $skillsMaster->skills_questions->pluck('id')->toArray();
            $updatedQuestionIds = [];
            foreach ($request->skill_questions as $questionData) {
                // Skip any 'new' question entry where the 'question' is empty or null
                if (isset($questionData['question']) && is_null($questionData['question']) || empty($questionData['question'])) {
                    continue; // Skip the 'new' entry with no question
                }

                if (!empty($questionData['id']) && in_array($questionData['id'], $existingQuestionIds)) {
                    $skillsQuestion = SkillsQuestion::find($questionData['id']);
                    if ($skillsQuestion) {
                        $skillsQuestion->update([
                            'questions' => $questionData['question'],
                        ]);
                        $updatedQuestionIds[] = $questionData['id'];
                    }
                } else {
                    SkillsQuestion::create([
                        'skills_id' => $skillsMaster->id,
                        'questions' => $questionData['question'],
                        'status' => 1,
                    ]);
                }
            }

            // Delete Removed Questions
            $questionsToDelete = array_diff($existingQuestionIds, $updatedQuestionIds);
            SkillsQuestion::whereIn('id', $questionsToDelete)->delete();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Event ' . $request->title . ' updated successfully', 'redirect' => route('skillsassetment.edit', ['skillsassetment' => $skillsMaster->id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }

    /*================================================================================================
        No           : 9
        Purpose      : delete article
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->hasValidSignature()) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid Request']);
            } else {
                $article = SkillsMaster::find($request->skillsassetment);
                if ($article) {
                    SkillsQuestion::where('skills_id', $article->id)->delete();
                    QuestionAnswerMapping::where('skills_id', $article->id)->delete();
                    $article->delete();
                    DB::commit();
                    return response()->json(['status' => 'success', 'message' => 'Assessment deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Assessment not found";
                    return response()->json(['status' => 'failed', 'message' => $message]);
                }
            }
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }

    /*================================================================================================
        No           : 10
        Purpose      : article status update
        Created By   : Vidhi Desai
        Created On   : 22-11-2024
        Updated On   : 22-11-2024
    ================================================================================================*/
    public function status(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'checked' => 'required',
            ];

            $messages = [
                'checked.required' => 'Status is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            if ($request->checked == 1) {
                $status = 1;
                $statusmsg = 'Published';
            } else {
                $status = 2;
                $statusmsg = 'Un-Published';
            }
            SkillsMaster::where('id', $request->skillsassetment)->update(['status' => $status]);
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Skills ' . $statusmsg . ' Successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }
}
