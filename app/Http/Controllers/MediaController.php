<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Media;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Aavin Seth
        Created On   : 09-06-2022
        Updated On   : 09-06-2022
    ================================================================================================*/
    

    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Aavin Seth
        Created On   : 09-06-2022
        Updated On   : 09-06-2022
    ================================================================================================*/
    public function __construct()
    {
        
    }

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Aavin Seth
        Created On   : 09-06-2022
        Updated On   : 09-06-2022
    ================================================================================================*/
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /*================================================================================================
        No           : 5
        Purpose      : save data to db
        Created By   : Aavin Seth
        Created On   : 09-06-2022
        Updated On   : 09-06-2022
    ================================================================================================*/
    public function store(Request $request)
    {
        try {
            if($request->tp == 'image') {
                switch ($request->mt) {
                    case 'mainbanner':
                    case 'key-highlights':
                    case 'UpcomingEvents':
                    case 'eventgallery':
                    case 'aboutus':
                    case 'contactus':
                    case 'resource':
                    case 'upcomingeventmain':
                        $rules = [
                            'file' => 'required|mimes:jpg,jpeg,png|max:1000',
                        ];
    
                        $messages = [];
                        break;
                    default:
                        return response()->json(['status'=>'failed','message'=> $request->nm.' media is not allowed.'], 400);
                        break;
                }
            }
            if ($request->tp == 'video_thumbnail') {
                switch ($request->mt) {
                    case 'key-highlights':
                        $rules = [
                            'file' => 'required|mimes:jpg,jpeg,png|max:1000',
                        ];
                        $messages = [];
                        break;
                    default:
                        return response()->json(['status'=>'failed','message'=> $request->nm.' media is not allowed.'], 400);
                        break;
                }
            }

            if($request->tp == 'attachment') {
                switch ($request->mt) {
                    case 'academics':
                        if(gettype($request->file('file')) == 'array') {
                            $rules = [
                                'file.0' => 'required|mimes:pdf|max:5000',
                            ];
                        } else {
                            $rules = [
                                'file' => 'required|mimes:pdf|max:5000',
                            ];
                        }
    
                        $messages = [];
                        break;
                    default:
                        return response()->json(['status'=>'failed','message'=> $request->nm.' media is not allowed.'], 400);
                        break;
                }
            }

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Validation Errors','errors' => $validator->errors()], 400);
            }

            if(gettype($request->file('file')) == 'array') {
                $file = $request->file('file')[0];
            } else {
                $file = $request->file('file');
            }
            
            $file_path = $file->getRealPath();
            $file_name = $file->getClientOriginalName();
            $file_ext = $file->extension();
            $file_size = $file->getSize();
            $file_mimetype = $file->getMimeType();
            // $name = uniqid() . '_' . Str::of(trim(Str::slug($file_name, '-')))->lower().'.'.$file_ext;
            $name = $file->hashName();
            $res = '';
            if($request->tp == 'image') {
                switch ($request->mt) {
                    case 'mainbanner':
                    case 'key-highlights':
                    case 'eventgallery':
                    case 'UpcomingEvents':
                    case 'aboutus':
                    case 'contactus':
                    case 'resource':
                    case 'upcomingeventmain':
                    //     Storage::disk('public')->putFileAs('assets/images/'.$request->mt, $file, $name);
                    //     break;
                    // default:
                    //     $file->move(public_path('assets/uploads'),$name);
                    //     break;
                    $filePath = 'assets/images/' . $request->mt . '/' . $name;
                    $storage = Storage::disk('s3');
       
                    // Upload file to S3 bucket
                    $res = $storage->put($filePath, file_get_contents($file)); 
                    // if ($res) {
                    //     //dd($storage->url($filePath));
                       
                    //     // return $storage->url($filePath);
                    // } else {
                    //     return 'error uploading to S3';
                    // }
                    break;
        
                default:
                    // Fallback for other file types - you can also upload these to S3 if needed
                    $filePath = 'assets/uploads/' . $name;
                    $storage = Storage::disk('s3');
        
                    $res = $storage->put($filePath, file_get_contents($file));
                    if ($res) {
                        return $storage->url($filePath);
                    } else {
                        return 'error uploading to S3';
                    }
                    break;
                }
            }

            // if($request->tp == 'attachment') {
            //     switch ($request->mt) {
            //         case 'academics':
            //             Storage::disk('public')->putFileAs('assets/uploads/'.$request->mt, $file, $name);
            //             break;
            //         default:
            //             $file->move(public_path('assets/uploads'),$name);
            //             break;
            //     }
            // }
            // if($request->tp == 'video') {
            //     switch ($request->mt) {
            //         case 'upload_events':
            //             Storage::disk('public')->putFileAs('assets/videos/'.$request->mt, $file, $name);
            //             break;
            //         default:
            //             $file->move(public_path('assets/uploads/videos'), $name);
            //             break;
            //     }
            // }

            $data = array('name' => $name, 'original_name' => $file_name, 'mime_type' => $file_mimetype, 'size' => $file_size, 'models' => $request->mt);
            $media_id = Media::create($data)->id;
            return response()->json(['name'=> $name,'original_name' => $file_name,'media_id' => $media_id]);
        } catch (ModelNotFoundException $exception) {
            $message = "Something went wrong!";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            $message = $exception->getMessage();
            // $message = "Something went wrong!!";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            $message = $exception->getMessage();
            // $message = "Something went wrong!!!";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (NotReadableException $exception) {
            $message = $exception->getMessage();
            // $message = "Something went wrong!!!!";
            return response()->json(['status'=>'failed','message'=>$message]);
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function edit(Article $article)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Article $article)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function destroy(Article $article)
    {
        //
    }
}
