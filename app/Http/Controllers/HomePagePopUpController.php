<?php

namespace App\Http\Controllers;

use App\Models\HomepagePopup;
use Carbon\Carbon;
use App\Models\Media;
use App\Models\PageContent;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HomePagePopUpController extends Controller
{
    use HelperTrait;


    /*================================================================================================
        No           : 1
        Purpose      : homepage
        Created By   : Vidhi Desai
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
    ================================================================================================*/
    public function index(Request $request)
    {

        $search_article = $request->input('search_article');

        $data['articles'] = HomepagePopup::when($search_article, function ($query, $search_article) {
            return $query->where('url', 'like', '%' . $search_article . '%');
        })->orderBy('id', 'desc')->paginate(10);
        $data['existingEntry'] = HomepagePopup::whereNull('deleted_at')->first();
        return view()->first(['admin.protected.homepagepopup', 'admin.protected.homepagepopup'], $data);
    }

    /*================================================================================================
        No           : 2
        Purpose      : About us status update
        Created By   : Vidhi Desai
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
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
            HomepagePopup::where('id', $request->homepagepopup)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Pop Up Banner ' . $statusmsg . ' Successfully']);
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
        Purpose      : delete event gallery
        Created By   : Vidhi Desai
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
    ================================================================================================*/
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->hasValidSignature()) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid Request']);
            } else {
                $homepagepopup = HomepagePopup::where('id', $request->homepagepopup)->get()->first();
                if ($homepagepopup) {
                    HomepagePopup::where('id', $homepagepopup->id)->delete();
                    DB::commit();
                    return response()->json(['status' => 'success', 'message' => 'Banner deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "Banner not found";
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
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
    ================================================================================================*/
    public function create()
    {
        return view()->first(['admin.protected.homepagepopup-form', 'admin.protected.homepagepopup-form']);
    }

    /*================================================================================================
        No           : 5
        Purpose      : create Event Gallery
        Created By   : Vidhi Desai
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
    ================================================================================================*/
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'url' => 'required|url',
            ];
            $messages = [
                'url.required' => 'URL is required',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $homepagepopup = $request->url;

            $data = array(
                'url' => $homepagepopup,

            );
            $article_id = HomepagePopup::create($data)->id;

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Banner ' . $request->title . ' added successfully', 'redirect' => route('homepagepopup.edit', ['homepagepopup' => $article_id])]);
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
        Created On   : 11-12-2114
        Updated On   : 11-12-2114
    ================================================================================================*/
    public function edit($id)
    {
        $data['article'] = HomepagePopup::findOrFail($id);
        return view()->first(['admin.protected.homepagepopup-form', 'admin.protected.homepagepopup-form'], $data);
    }
    /*================================================================================================
        No           : 9
        Purpose      : update form
        Created By   : Vidhi Desai
        Created On   : 12-11-2114
        Updated On   : 12-11-2114
    ================================================================================================*/
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'url' => 'required|url',
            ];
            $messages = [
                'url.required' => 'URL is required',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $homepagepopup = HomepagePopup::where('id', $request->homepagepopup)->get()->first();
            if ($homepagepopup) {

                $popupId  = $request->url;

                $data = array(
                    'url' => $popupId,

                );
                HomepagePopup::where('id', $request->homepagepopup)->update($data);
            } else {
                return response()->json(['status' => 'failed', 'message' => 'Banner Not Found'], 404);
            }
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Banner ' . $request->title . ' updated successfully', 'redirect' => route('homepagepopup.edit', ['homepagepopup' => $homepagepopup->id])]);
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
