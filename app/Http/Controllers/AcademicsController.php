<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Media;
use App\Models\Article;
use App\Models\ArticleAboutUsMapping;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ArticleContent;
use App\Models\ArticleTagsMapping;
use Illuminate\Support\Facades\DB;
use App\Models\ArticleResourcesMapping;
use App\Models\EventRegister;
use App\Models\Nomination;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AcademicsController extends Controller
{
    use HelperTrait;

    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/


    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function __construct() {}

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');

        $data['articles'] = Article::where('type', 2)->when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%' . $search_article . '%');
        })->orderBy('id', 'desc')->paginate(10);
        return view()->first(['admin.protected.academics', 'admin.protected.academics'], $data);
    }


    /*================================================================================================
        No           : 4
        Purpose      : create form
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function create()
    {
        $article = null;
        return view()->first(['admin.protected.academics-form', 'admin.protected.academics-form'], compact('article'));
    }

    /*================================================================================================
        No           : 5
        Purpose      : create form
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function store(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'about_event' => 'nullable|array',
                'about_event.*' => 'nullable|string',
                'startdate' => 'required|date',
                'enddate' => 'required|date|after_or_equal:startdate',
                'event_description' => 'required',
                'images' => 'nullable',
                'start_time' => 'required',
                'end_time' => 'required',
                'meta_tags' => 'required|max:100',
                'meta_description' => 'required|max:100',
                'meta_title' => 'required|max:100',
                'focus_phrase' => 'required|max:100',
                'phrase_synonyms' => 'required|max:100',
                'canonical_url' => 'required|max:100',
                'schema' => 'required|max:100',
                'seo_image_name' => 'required|max:100',
                'seo_alt_text' => 'required|max:100',
                'seo_image_title' => 'required|max:100',
            ];

            $messages = [
                'articletitle.required' => 'Article Name is required',
                'articletitle.max' => 'Max character allowed 100',
                'startdate.required' => 'Start Date is required',
                'startdate.date' => 'Invalid Start Date format',
                'enddate.required' => 'End Date is required',
                'enddate.date' => 'Invalid End Date format',
                'enddate.after_or_equal' => 'End Date should be equal or greated than Start Date',
                'description.required' => 'Description is required',
                'start_time.required' => 'Start Time is required',
                'end_time.required' => 'End Time is required',
                'meta_tags.required' => 'Meta Keyword is required',
                'meta_tags.max' => 'Max character allowed 100',
                'meta_description.required' => 'Meta Description is required',
                'meta_description.max' => 'Max character allowed 100',
                'meta_title.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'focus_phrase.required' => 'Focus Prase is required',
                'canonical_url.required' => 'Canonical Url is required',
                'schema.required' => 'Schema is required',
                'seo_image_name.required' => 'Image Name is required',
                'seo_alt_text.required' => 'Seo Alt Text is required',
                'seo_image_title.required' => 'Image Title is required',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $articlecontent = [];
            $image = '';
            $imagesize = 0;
            $articletitle = Str::of($request->articletitle)->trim();
            $start_time = $request->start_time;
            $end_time = $request->end_time;

            $meta_tags = $request->meta_tags;
            $meta_description = $request->meta_description;
            $meta_title = $request->meta_title;
            $focus_phrase = $request->focus_phrase;
            $phrase_synonyms = $request->phrase_synonyms;
            $canonical_url = $request->canonical_url;
            $schema = $request->schema;
            $seo_image_name = $request->seo_image_name;
            $seo_alt_text = $request->seo_alt_text;
            $seo_image_title = $request->seo_image_title;

            if (isset($request->images) && count($request->images) > 0) {
                foreach ($request->input('images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $image = $media->name;
                    $imagesize = $media->size;
                }
            }

            $data = array(
                'title' => $articletitle,
                'image' => $image,
                'image_size' => $imagesize,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'meta_tags' => $meta_tags,
                'meta_description' => $meta_description,
                'meta_title' => $meta_title,
                'focus_phrase' => $focus_phrase,
                'phrase_synonyms' => $phrase_synonyms,
                'canonical_url' => $canonical_url,
                'schema' => $schema,
                'seo_image_name' => $seo_image_name,
                'seo_alt_text' => $seo_alt_text,
                'seo_image_title' => $seo_image_title,
                'start_date' => Carbon::parse($request->startdate)->format('Y-m-d'),
                'end_date' => Carbon::parse($request->enddate)->format('Y-m-d'),
                'user_id' => auth()->user()->id,
                'type' => 2,
            );
            $article_id = Article::create($data)->id;
            if (isset($request->about_event)) {
                foreach ($request->about_event as $aboutEvent) {
                    ArticleAboutUsMapping::create([
                        'article_id' => $article_id,
                        'about_event' => $aboutEvent,
                    ]);
                }
            }
            $articlecontent[] = ['article_id' => $article_id, 'description' => $request->event_description, 'title' => null, 'media_size' => null, 'type' => 1, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()];
            if (isset($request->attachments)) {
                if (count($request->input('attachments')) > 0) {
                    foreach ($request->input('attachments', []) as $file) {
                        $media = Media::findOrFail($file);
                        $name = $media->name;
                        $original_name = $media->original_name;
                        $attachmentsize = $media->size;
                        $articlecontent[] = ['article_id' => $article_id, 'description' => $name, 'title' => $original_name, 'media_size' => $attachmentsize, 'type' => 4, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()];
                    }
                }
            }

            ArticleContent::insert($articlecontent);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Event ' . $request->title . ' added successfully', 'redirect' => route('upcomingevent.edit', ['upcomingevent' => $article_id])]);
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
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function show(Article $article)
    {
        //
    }

    /*================================================================================================
        No           : 7
        Purpose      : edit form
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = Article::where('type', 2)->with(['article_contents', 'articleAboutUsMappings'])->findOrFail($id);
        return view()->first(['admin.protected.academics-form', 'admin.protected.academics-form'], $data);
    }

    /*================================================================================================
        No           : 8
        Purpose      : update form
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function update(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'about_event' => 'nullable|array',
                'about_event.*' => 'nullable|string',
                'meta_tags' => 'required|max:100',
                'meta_description' => 'required|max:100',
                'meta_title' => 'required|max:100',
                'focus_phrase' => 'required|max:100',
                'phrase_synonyms' => 'required|max:100',
                'canonical_url' => 'required|max:100',
                'schema' => 'required|max:100',
                'startdate' => 'required|date',
                'enddate' => 'required|date|after_or_equal:startdate',
                'event_description' => 'required',
                'images' => 'nullable|array',
                'start_time' => 'required',
                'end_time' => 'required',
                'seo_image_name' => 'required|max:100',
                'seo_alt_text' => 'required|max:100',
                'seo_image_title' => 'required|max:100',
            ];
            $messages = [
                'articletitle.required' => 'Event Title is required',
                'articletitle.max' => 'Max character allowed 100',
                'startdate.required' => 'Start Date is required',
                'startdate.date' => 'Invalid Start Date format',
                'enddate.required' => 'End Date is required',
                'enddate.date' => 'Invalid End Date format',
                'enddate.after_or_equal' => 'End Date should be equal or greated than Start Date',
                'start_time.required' => 'Start Time is required',
                'end_time.required' => 'End Time is required',
                'meta_tags.required' => 'Meta Keyword is required',
                'meta_tags.max' => 'Max character allowed 100',
                'meta_description.required' => 'Meta Description is required',
                'meta_description.max' => 'Max character allowed 100',
                'meta_title.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'focus_phrase.required' => 'Focus Prase is required',
                'canonical_url.required' => 'Canonical Url is required',
                'schema.required' => 'Schema is required',
                'seo_image_name.required' => 'Image Name is required',
                'seo_alt_text.required' => 'Seo Alt Text is required',
                'seo_image_title.required' => 'Image Title is required',

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }
            $article = Article::where('type', 2)->where('id', $request->upcomingevent)->with('article_contents')->get()->first();
            if ($article) {
                $articlecontent = [];
                $image = '';
                $imagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();

                $start_time = $request->start_time;
                $end_time = $request->end_time;
                $meta_tags = $request->meta_tags;
                $meta_description = $request->meta_description;
                $meta_title = $request->meta_title;
                $focus_phrase = $request->focus_phrase;
                $phrase_synonyms = $request->phrase_synonyms;
                $canonical_url = $request->canonical_url;
                $schema = $request->schema;
                $seo_image_name = $request->seo_image_name;
                $seo_alt_text = $request->seo_alt_text;
                $seo_image_title = $request->seo_image_title;

                if (!is_numeric($request->images[0])) {
                    $image = $article->image;
                    $imagesize = $article->image_size;
                } else {
                    if (isset($request->images) && count($request->images) > 0) {
                        foreach ($request->input('images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $image = $media->name;
                            $imagesize = $media->size;
                        }
                    }
                }
                // $article_attachments = collect($article->article_contents)->where('type', 4);
                $articlecontent[] = ['article_id' => $article->id, 'description' => $request->event_description, 'title' => null, 'media_size' => null, 'type' => 1, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()];

                // foreach ($request->input('attachments', []) as $file) {
                //     if(!is_numeric($file)) {
                //         $att = $article_attachments->where('description', $file)->first();
                //         $name = $att->description;
                //         $original_name = $att->title;
                //         $attachmentsize = $att->media_size;
                //     } else {
                //         $media = Media::findOrFail($file);
                //         $name = $media->name;
                //         $original_name = $media->original_name;
                //         $attachmentsize = $media->size;
                //     }
                //     $articlecontent[] = ['article_id'=>$article->id, 'description'=>$name, 'title'=>$original_name, 'media_size'=>$attachmentsize, 'type' => 4, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()];
                // }

                $data = array(
                    'title' => $articletitle,
                    'image' => $image,
                    'image_size' => $imagesize,
                    'meta_tags' => $meta_tags,
                    'meta_description' => $meta_description,
                    'meta_title' => $meta_title,
                    'focus_phrase' => $focus_phrase,
                    'phrase_synonyms' => $phrase_synonyms,
                    'canonical_url' => $canonical_url,
                    'schema' => $schema,
                    'seo_image_name' => $seo_image_name,
                    'seo_alt_text' => $seo_alt_text,
                    'seo_image_title' => $seo_image_title,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'start_date' => Carbon::parse($request->startdate)->format('Y-m-d'),
                    'end_date' => Carbon::parse($request->enddate)->format('Y-m-d'),
                );
                Article::where('type', 2)->where('id', $article->id)->update($data);
                ArticleContent::where('article_id', $article->id)->delete();
                ArticleContent::insert($articlecontent);
                // Handle about_event (updating the ArticleAboutUsMapping)
                if (isset($request->about_event)) {
                    // Delete existing about_event mappings
                    ArticleAboutUsMapping::where('article_id', $article->id)->delete();

                    // Insert new about_event data
                    foreach ($request->about_event as $aboutEvent) {
                        ArticleAboutUsMapping::create([
                            'article_id' => $article->id,
                            'about_event' => $aboutEvent,
                        ]);
                    }
                }
            } else {
                return response()->json(['status' => 'failed', 'message' => 'Events not found'], 404);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Event ' . $request->title . ' updated successfully', 'redirect' => route('upcomingevent.edit', ['upcomingevent' => $article->id])]);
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
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->hasValidSignature()) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid Request']);
            } else {
                $article = Article::where('type', 2)->where('id', $request->upcomingevent)->get()->first();
                if ($article) {
                    ArticleResourcesMapping::where('article_id', $article->id)->delete();
                    ArticleTagsMapping::where('article_id', $article->id)->delete();
                    ArticleContent::where('article_id', $article->id)->delete();
                    Article::where('type', 2)->where('id', $article->id)->delete();
                    DB::commit();
                    return response()->json(['status' => 'success', 'message' => 'Event deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Event not found";
                    return response()->json(['status' => 'failed', 'message' => $message]);
                }
            }
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }

    /*================================================================================================
        No           : 10
        Purpose      : article status update
        Created By   : Aavin Seth
        Created On   : 19-07-2023
        Updated On   : 19-07-2023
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
            Article::where('type', 2)->where('id', $request->academic)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Event ' . $statusmsg . ' Successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status' => 'failed', 'message' => $message]);
        }
    }


    public function eventregister()
    {
        $data['event_registers'] = EventRegister::with(['organization', 'article'])
            ->orderBy('id', 'desc')->wherenull('deleted_at')
            ->paginate(10);
        return view('admin.protected.eventregister', $data);
    }


    public function nominateduser()
    {
        $data['nominate_user'] = Nomination::with(['article'])
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('admin.protected.nominateduser', $data);
    }
}
