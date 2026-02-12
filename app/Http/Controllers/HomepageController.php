<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Media;
use App\Models\PageContent;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HomepageController extends Controller
{
    use HelperTrait;

     /*================================================================================================
        No           : 1
        Purpose      : homepage
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function index(Request $request)
    {

        $search_article = $request->input('search_article');

        $data['articles'] = PageContent::where('type', 4)->when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%' . $search_article . '%');
        })->orderBy('id', 'desc')->paginate(10);
        $data['existingEntry'] = PageContent::where('type', 4)->whereNull('deleted_at')->first();
        return view()->first(['admin.protected.homepage', 'admin.protected.homepage'], $data);
    }

    /*================================================================================================
        No           : 2
        Purpose      : homepage status update
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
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
            PageContent::where('id', $request->homepage)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'SEO ' . $statusmsg . ' Successfully']);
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
        No           : 3
        Purpose      : delete homepage
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function destroy(Request $request)
    {
        
        DB::beginTransaction();
        try {
            if (!$request->hasValidSignature()) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid Request']);
            } else {
                $homepage = PageContent::where('id', $request->homepage)->get()->first();
                if ($homepage) {
                    PageContent::where('id', $homepage->id)->delete();
                    DB::commit();
                    return response()->json(['status' => 'success', 'message' => 'SEO Fields deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "SEO Fields not found";
                    return response()->json(['status' => 'failed', 'message' => $message]);
                }
            }
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $message = $exception->getMessage();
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
        No           : 4
        Purpose      : create form view
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.homepage-form', 'admin.protected.homepage-form']);
    }

    /*================================================================================================
        No           : 5
        Purpose      : create homepage
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'title' => 'required|max:100',
                'meta_keywords' => 'required|max:100',
                'meta_description' => 'required|max:100',
                'meta_title' => 'required|max:100',
                'focus_phrase' => 'required|max:100',
                'phrase_synonyms' => 'required|max:100',
                'canonical_url' => 'required|max:100',
                'schema' => 'required|max:100',
            ];

            $messages = [
                'title.required' => 'Article Name is required',
                'title.max' => 'Max character allowed 100',
                'meta_keywords.required' => 'Meta Keyword is required',
                'meta_keywords.max' => 'Max character allowed 100',
                'meta_description.required' => 'Meta Description is required',
                'meta_description.max' => 'Max character allowed 100',
                'meta_title.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'focus_phrase.required' => 'Focus Prase is required',
                'canonical_url.required' => 'Canonical Url is required',
                'schema.required' => 'Schema is required',
               
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

          
            $title = Str::of($request->title)->trim();
            $meta_keywords = $request->meta_keywords;
            $meta_description = $request->meta_description;
            $meta_title = $request->meta_title;
            $focus_phrase = $request->focus_phrase;
            $phrase_synonyms = $request->phrase_synonyms;
            $canonical_url = $request->canonical_url;
            $schema = $request->schema;
         
            $data = array(
                'title' => $title,
                'meta_keywords' => $meta_keywords,
                'meta_description' => $meta_description,
                'meta_title' => $meta_title,
                'focus_phrase' => $focus_phrase,
                'phrase_synonyms' => $phrase_synonyms,
                'canonical_url' => $canonical_url,
                'schema' => $schema,
                'type' => 4,
            );
            $article_id = PageContent::create($data)->id;

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'SEO Fields ' . $request->title . ' added successfully', 'redirect' => route('homepage.edit', ['homepage' => $article_id])]);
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
        No           : 6
        Purpose      : edit form
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = PageContent::findOrFail($id);
        return view()->first(['admin.protected.homepage-form', 'admin.protected.homepage-form'], $data);
    }
    /*================================================================================================
        No           : 9
        Purpose      : update form
        Created By   : Vidhi Desai
        Created On   : 12-02-2024
        Updated On   : 12-02-2024
    ================================================================================================*/
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'title' => 'required|max:100',
               
                'meta_keywords' => 'required|max:100',
                'meta_description' => 'required|max:100',
                'meta_title' => 'required|max:100',
                'focus_phrase' => 'required|max:100',
                'phrase_synonyms' => 'required|max:100',
                'canonical_url' => 'required|max:100',
                'schema' => 'required|max:100',
            
            ];

            $messages = [
                'title.required' => 'Key highlights Title is required',
                'title.max' => 'Max character allowed 100',
                'meta_keywords.required' => 'Meta Keyword is required',
                'meta_keywords.max' => 'Max character allowed 100',
                'meta_description.required' => 'Meta Description is required',
                'meta_description.max' => 'Max character allowed 100',
                'meta_title.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'focus_phrase.required' => 'Focus Prase is required',
                'canonical_url.required' => 'Canonical Url is required',
                'schema.required' => 'Schema is required',
               
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $homepage = PageContent::where('id', $request->homepage)->get()->first();
            if ($homepage) {
              
                $title = Str::of($request->title)->trim();

                $meta_keywords = $request->meta_keywords;
                $meta_description = $request->meta_description;
                $meta_title = $request->meta_title;
                $focus_phrase = $request->focus_phrase;
                $phrase_synonyms = $request->phrase_synonyms;
                $canonical_url = $request->canonical_url;
                $schema = $request->schema;

                $data = array(
                    'title' => $title,
                    'meta_keywords' => $meta_keywords,
                    'meta_description' => $meta_description,
                    'meta_title' => $meta_title,
                    'focus_phrase' => $focus_phrase,
                    'phrase_synonyms' => $phrase_synonyms,
                    'canonical_url' => $canonical_url,
                    'schema' => $schema,
                    'type' => 4,
                );

                PageContent::where('id', $request->homepage)->update($data);
            } else {
                return response()->json(['status' => 'failed', 'message' => 'Banner Not Found'], 404);
            }
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'SEO Fields ' . $request->title . ' updated successfully', 'redirect' => route('homepage.edit', ['homepage' => $homepage->id])]);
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
