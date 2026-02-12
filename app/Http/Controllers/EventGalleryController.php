<?php

namespace App\Http\Controllers;

use Validator;
use Carbon\Carbon;
use App\Models\Media;
use App\Models\Article;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use App\Models\EventGallery;
use Illuminate\Http\Request;
use App\Models\ArticleContent;
use App\Models\ArticleTagsMapping;
use Illuminate\Support\Facades\DB;
use App\Models\ArticleResourcesMapping;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EventGalleryController extends Controller
{
    use HelperTrait;
    
    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    

    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function __construct()
    {
        
    }

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['articles'] = EventGallery::when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%'.$search_article.'%');
        })->orderBy('id','desc')->paginate(10);

        return view()->first(['admin.protected.eventgallery', 'admin.protected.eventgallery'], $data);
    }

    /*================================================================================================
        No           : 4
        Purpose      : Event Gallery status update
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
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

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            if($request->checked == 1) {
                $status = 1;
                $statusmsg = 'Published';
            } else {
                $status = 2;
                $statusmsg = 'Un-Published';
            }
            EventGallery::where('id', $request->eventgallery)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Banner '.$statusmsg.' Successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    /*================================================================================================
        No           : 5
        Purpose      : delete event gallery
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if(!$request->hasValidSignature()) {
                return response()->json(['status'=>'failed', 'message'=>'Invalid Request']);
            } else {
                $eventgallery = EventGallery::where('id',$request->banner)->get()->first();
                if($eventgallery) {
                    EventGallery::where('id', $eventgallery->id)->delete();
                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'Banner deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Banner not found";
                    return response()->json(['status'=>'failed','message'=>$message]);
                }
            }
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    /*================================================================================================
        No           : 6
        Purpose      : create form view
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.eventgallery-form', 'admin.protected.eventgallery-form']);
    }

    /*================================================================================================
        No           : 7
        Purpose      : create Event Gallery
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:200',
                'images' => 'required|array',

                'meta_keywords' => 'required|max:100',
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
                'articletitle.max' => 'Max character allowed 200',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required',
                'meta_keywords.required' => 'Meta Keyword is required',
                'meta_keywords.max' => 'Max character allowed 100',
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

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $image = '';
            $imagesize = 0;
            $articletitle = Str::of($request->articletitle)->trim();

            $meta_keywords = $request->meta_keywords;
            $meta_description = $request->meta_description;
            $meta_title = $request->meta_title;
            $focus_phrase = $request->focus_phrase;
            $phrase_synonyms = $request->phrase_synonyms;
            $canonical_url = $request->canonical_url;
            $schema = $request->schema;
            $seo_image_name = $request->seo_image_name;
            $seo_alt_text = $request->seo_alt_text;
            $seo_image_title = $request->seo_image_title;

            if(isset($request->images) && count($request->images) > 0) {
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
                'meta_keywords' => $meta_keywords,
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
            );
           
            $article_id = EventGallery::create($data)->id;

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Banner '.$request->title.' added successfully','redirect'=>route('banner.edit', ['banner' => $article_id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    /*================================================================================================
        No           : 8
        Purpose      : edit form
        Created By   : Vidhi Desai
        Created On   : 14-02-2024
        Updated On   : 14-02-2024
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = EventGallery::findOrFail($id);
        return view()->first(['admin.protected.eventgallery-form', 'admin.protected.eventgallery-form'], $data);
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
                'articletitle' => 'required|max:200',
                'images' => 'required|array',
                'meta_keywords' => 'required|max:100',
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
                'articletitle.max' => 'Max character allowed 200',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required',

                'meta_keywords.required' => 'Meta Keyword is required',
                'meta_keywords.max' => 'Max character allowed 100',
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

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $event_gallery = EventGallery::where('id',$request->banner)->get()->first();
            if($event_gallery) {
                $image = '';
                $imagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();

                $meta_keywords = $request->meta_keywords;
                $meta_description = $request->meta_description;
                $meta_title = $request->meta_title;
                $focus_phrase = $request->focus_phrase;
                $phrase_synonyms = $request->phrase_synonyms;
                $canonical_url = $request->canonical_url;
                $schema = $request->schema;
                $seo_image_name = $request->seo_image_name;
                $seo_alt_text = $request->seo_alt_text;
                $seo_image_title = $request->seo_image_title;
    
                if(!is_numeric($request->images[0])) {
                    $image = $event_gallery->image;
                    $imagesize = $event_gallery->image_size;
                } else {
                    if(isset($request->images) && count($request->images) > 0) {
                        foreach ($request->input('images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $image = $media->name;
                            $imagesize = $media->size;
                        }
                    }
                }
                
                $data = array(
                    'title' => $articletitle,
                    'image' => $image,
                    'image_size' => $imagesize,
                    'meta_keywords' => $meta_keywords,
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

                EventGallery::where('id', $request->banner)->update($data);

            } else {
                return response()->json(['status'=>'failed','message'=>'Banner Not Found'], 404);
            }
            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Banner '.$request->title.' updated successfully','redirect' => route('banner.edit',['banner' => $event_gallery->id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

}
