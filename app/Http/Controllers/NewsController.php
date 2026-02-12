<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Media;
use App\Models\Article;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ArticleContent;
// use App\Models\Resource;
// use App\Models\Tag;
use App\Models\ArticleTagsMapping;
use Illuminate\Support\Facades\DB;
use App\Models\ArticleResourcesMapping;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsController extends Controller
{
    use HelperTrait;

    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/


    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function __construct() {}

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');

        $data['articles'] = Article::where('type', 1)->when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%' . $search_article . '%');
        })->orderBy('id', 'desc')->paginate(10);
        return view()->first(['admin.protected.news', 'admin.protected.news'], $data);
    }

    /*================================================================================================
        No           : 4
        Purpose      : create form
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.news-form', 'admin.protected.news-form']);
    }

    /*================================================================================================
        No           : 5
        Purpose      : create form
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 20-06-2022
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'video_url' => 'nullable|url',
                'banner_description' => 'required',
                'images' => 'required|array',
                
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
                'articletitle.required' => 'Title Name is required',
                'articletitle.max' => 'Max character allowed 100',
                'banner_description.required' => 'Description is required',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required',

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

            $image = '';
            $imagesize = 0;
            $articletitle = Str::of($request->articletitle)->trim();
            // $slug = Str::of($articletitle)->slug('-')->lower();
            $video_url = $request->input('video_url', null);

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
                // 'slug' => $slug,
                'image' => $image,
                'image_size' => $imagesize,
                'video_url' => $video_url,
                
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
                'user_id' => auth()->user()->id,
                'type' => 1,
            );
            $article_id = Article::create($data)->id;

            ArticleContent::create(['article_id' => $article_id, 'description' => $request->banner_description, 'type' => 1]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Main Banner ' . $request->title . ' added successfully', 'redirect' => route('mainbanner.edit', ['mainbanner' => $article_id])]);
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
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = Article::where('type', 1)->with('article_contents')->findOrFail($id);
        return view()->first(['admin.protected.news-form', 'admin.protected.news-form'], $data);
    }

    /*================================================================================================
        No           : 8
        Purpose      : update form
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100', 
                // 'articletitleslug' => 'required|max:100|unique:articles,slug,' .$request->news,
                'video_url' => 'nullable|url',
                'banner_description' => 'required',
                'images' => 'required|array',
                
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
                'articletitle.required' => 'Title is required',
                'articletitle.max' => 'Max character allowed 100',
                'banner_description.required' => 'Description is required',
                'images.required' => 'Image is required',
                'images.array' => 'Image image is required',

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

            $article = Article::where('type', 1)->where('id', $request->mainbanner)->get()->first();
            if ($article) {
                $image = '';
                $imagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();
                // $slug = Str::of($request->articletitleslug)->slug('-')->lower();
                $video_url = $request->input('video_url', null);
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

                $data = array(
                    'title' => $articletitle,
                    'video_url' => $video_url,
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

                );
                Article::where('type', 1)->where('id', $article->id)->update($data);
                ArticleContent::where('article_id', $article->id)->delete();
                ArticleContent::create(['article_id' => $article->id, 'description' => $request->banner_description, 'type' => 1]);
            } else {
                return response()->json(['status' => 'failed', 'message' => 'Main Banner not found'], 404);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Main Banner ' . $request->title . ' updated successfully', 'redirect' => route('mainbanner.edit', ['mainbanner' => $article->id])]);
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
        No           : 9
        Purpose      : delete article
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->hasValidSignature()) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid Request']);
            } else {
                $article = Article::where('type', 1)->where('id', $request->mainbanner)->get()->first();
                if ($article) {
                    ArticleResourcesMapping::where('article_id', $article->id)->delete();
                    ArticleTagsMapping::where('article_id', $article->id)->delete();
                    ArticleContent::where('article_id', $article->id)->delete();
                    Article::where('type', 1)->where('id', $article->id)->delete();
                    DB::commit();
                    return response()->json(['status' => 'success', 'message' => 'Main Banner deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Main Banner not found";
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
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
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
            Article::where('type', 1)->where('id', $request->news)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Main Banner ' . $statusmsg . ' Successfully']);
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
}
