<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Media;
use App\Models\Article;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ArticleContent;
use App\Models\ArticleTagsMapping;
use Illuminate\Support\Facades\DB;
use App\Models\ArticleResourcesMapping;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class KeyHighlightsController extends Controller
{
    use HelperTrait;
    public $notFound = 404;


    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
    ================================================================================================*/
    

    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
    ================================================================================================*/
    public function __construct()
    {
        
    }

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
    ================================================================================================*/
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['articles'] = Article::where('type', 3)->when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%'.$search_article.'%');
        })->orderBy('id','desc')->paginate(10);
        return view()->first(['admin.protected.keyhighlights', 'admin.protected.keyhighlights'], $data);
    }

    /*================================================================================================
        No           : 4
        Purpose      : key highlights status update
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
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
            Article::where('type', 3)->where('id',$request->keyhighlights)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Blogs '.$statusmsg.' Successfully']);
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
        Purpose      : delete key highlights
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if(!$request->hasValidSignature()) {
                return response()->json(['status'=>'failed', 'message'=>'Invalid Request']);
            } else {
                $article = Article::where('type', 3)->where('id',$request->blog)->get()->first();
                if($article) {
                    ArticleResourcesMapping::where('article_id',$article->id)->delete();
                    ArticleTagsMapping::where('article_id',$article->id)->delete();
                    ArticleContent::where('article_id',$article->id)->delete();
                    Article::where('type', 3)->where('id',$article->id)->delete();
                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'Blogs deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Blogs not found";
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
        Created By   : Prithvi Pillai
        Created On   : 09-02-2024
        Updated On   : 09-02-2024
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.keyhighlights-form', 'admin.protected.keyhighlights-form']);
    }

    /*================================================================================================
        No           : 7
        Purpose      : create Key Highlights
        Created By   : Prithvi Pillai
        Created On   : 12-02-2024
        Updated On   : 12-02-2024
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'articletitleslug' => 'required|unique:articles,slug',
                'metatitle' => 'required|max:100',
                'metatags' => 'required|max:100',
                'metadescription' => 'required|max:100',
                'description' => 'required',
                'images' => 'nullable|array',
                'videourl' => 'nullable|url',
                'video_thumbnail' => 'nullable|array'
            ];

            $messages = [
                'articletitle.required' => 'Article Name is required',
                'articletitle.max' => 'Max character allowed 100',
                'articletitleslug.unique' => 'This slug is already taken',
                'metatitle.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'metatags.required' => 'Meta Tags is required',
                'metatags.max' => 'Max character allowed 100',
                'metadescription.required' => 'Meta Description is required',
                'metadescription.max' => 'Max character allowed 100',
                'description.required' => 'Description is required',
                'images.*.mimes' => 'Only images (jpg, jpeg, png, gif) are allowed',
                'images.*.max' => 'Image size cannot exceed 10MB',
                'video_thumbnail.image' => 'Thumbnail must be an image',
                'video_thumbnail.mimes' => 'Only jpg, jpeg, and png are allowed for the thumbnail',
                'video_thumbnail.max' => 'Thumbnail size cannot exceed 1MB',
                // 'images.required' => 'Article image is required',
                // 'images.array' => 'Article image is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $image = '';
            $imagesize = 0;
            $videoThumbnail = '';
            $videoThumbnailSize = 0;
            $articletitle = Str::of($request->articletitle)->trim();
            $slug = Str::of($articletitle)->slug('-')->lower();

            if(isset($request->images) && count($request->images) > 0) {
                foreach ($request->input('images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $image = $media->name;
                    $imagesize = $media->size;
                }
            }
            if(isset($request->video_thumbnail) && count($request->video_thumbnail) > 0) {
                foreach ($request->input('video_thumbnail', []) as $file) {
                    $media = Media::findOrFail($file);
                    $videoThumbnail = $media->name;
                    $videoThumbnailSize = $media->size;
                }
            }
           
            
            $data = array(
                'title' => $articletitle,
                'slug' => $slug,
                'image' => $image,
                'image_size' => $imagesize,
                'video_url' => $request->videourl,
                'video_thumbnail' => $videoThumbnail,
                'video_thumbnail_size' => $videoThumbnailSize,
                'meta_title' => $request->metatitle,
                'meta_tags' => $request->metatags,
                'meta_description' => $request->metadescription,
                'user_id' => auth()->user()->id,
                'type' => 3,
            );
            $article_id = Article::create($data)->id;

            ArticleContent::create(['article_id'=>$article_id,'description'=>$request->description,'type' => 1]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Blog'.$request->title.' added successfully','redirect'=>route('blogs.edit', ['blog' => $article_id])]);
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
        Created By   : Prithvi Pillai
        Created On   : 12-02-2024
        Updated On   : 12-02-2024
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = Article::where('type', 3)->with('article_contents')->findOrFail($id);
        return view()->first(['admin.protected.keyhighlights-form', 'admin.protected.keyhighlights-form'], $data);
    }

    /*================================================================================================
        No           : 9
        Purpose      : update form
        Created By   : Prithvi Pillai
        Created On   : 12-02-2024
        Updated On   : 12-02-2024
    ================================================================================================*/
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'articletitleslug' => 'required|max:100|unique:articles,slug,' .$request->blog,
                'metatitle' => 'required|max:100',
                'metatags' => 'required|max:100',
                'metadescription' => 'required|max:100',
                'description' => 'required',
                'images' => 'required|array',
            ];

            $messages = [
                'articletitle.required' => 'Blog Title is required',
                'articletitle.max' => 'Max character allowed 100',
                'articletitleslug.required' => 'This slug is already taken',
                'articletitleslug.max' => 'Max character allowed 100',
                'articletitleslug.unique' => 'This slug is already taken',
                'metatitle.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 100',
                'metatags.required' => 'Meta Tags is required',
                'metatags.max' => 'Max character allowed 100',
                'metadescription.required' => 'Meta Description is required',
                'metadescription.max' => 'Max character allowed 100',
                'description.required' => 'Description is required',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }
            $article = Article::where('type', 3)->where('id',$request->blog)->get()->first();
            if($article) {
             
                $image = '';
                $imagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();
                $slug = Str::of($request->articletitleslug)->slug('-')->lower();
    
                if(!is_numeric($request->images[0])) {
                    $image = $article->image;
                    $imagesize = $article->image_size;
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
                    'slug' => $slug,
                    'image' => $image,
                    'image_size' => $imagesize,
                    'meta_title' => $request->metatitle,
                    'meta_tags' => $request->metatags,
                    'meta_description' => $request->metadescription,
                );
                Article::where('type', 3)->where('id',$article->id)->update($data);
                ArticleContent::where('article_id',$article->id)->delete();
                ArticleContent::create(['article_id'=>$article->id,'description'=>$request->description,'type' => 1]);
            } else {
                return response()->json(['status'=>'failed','message'=>'Blog not found'], 404);
            }
            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Blogs '.$request->title.' updated successfully','redirect' => route('blogs.edit',['blog' => $article->id])]);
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
        No           : 10
        Purpose      : key highlights detail
        Created By   : Prithvi Pillai
        Created On   : 12-02-2024
        Updated On   : 12-02-2024
    ================================================================================================*/

    public function keyhighlightdetail(Request $request) {
        $slug = $request->slug;
        // $article = Article::where('type', 3)->where('slug', $slug)->with('article_contents')->findorfail($slug);
        // $article = Article::where('type', 3)->where('slug', $slug)->with('article_contents')->get();
        $article = Article::where('type', 3)->where('slug', $slug)->with('article_contents')->get();
        if(count($article) > 0){
            $article = json_decode($article);
            return view('key-highlight-detail', compact('article'));
        } else {
            // $data = (object) array();
            // $message = "Article not found";
            // return $this->errorResponse("", $message, $this->notFound);
            abort(404);
        }
    }
}
