<?php

namespace App\Traits;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

trait HelperTrait
{
    /*================================================================================================
        No           : 1
        Purpose      : model Not Found Exception
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function modelNotFoundException($data)
    {
        $model = Str::of($data)->afterLast('\\');
        $message = sprintf('No data found for %s', $model);

        return $message;
    }

    /*================================================================================================
        No           : 2
        Purpose      : validation errors
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function validatorErrors($errors)
    {
        $data['error'] = collect($errors)->map(function ($item) {
            return $item;
        })->flatten()->all();
        return $data;
    }

    /*================================================================================================
        No           : 3
        Purpose      : success response
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function successResponse($data, $message, $statusCode)
    {
        $response = [
          'success' => true,
          'status_code' => $statusCode,
          'message' => $message,
          'data' => $data
        ];
        return response()->json($response, $statusCode);
    }

    /*================================================================================================
        No           : 4
        Purpose      : error response
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function errorResponse($data, $error, $statusCode)
    {
        $response = [
          'success' => false,
          'status_code' => $statusCode,
          'message' => $error,
          'data' => $data
        ];
        return response()->json($response, $statusCode);
    }

    /*================================================================================================
        No           : 5
        Purpose      : null check
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function nullCheck($data)
    {
        return is_null($data) ? '' : $data;
    }

    /*================================================================================================
        No           : 6
        Purpose      : paginate articles
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function paginatearticles($data, $tagcat, $request, $textlimit = null)
    {
        $requestdata = collect(Arr::except($request->input(), ['page']))->map(function($item, $key) { return $key.'='.$item; })->join('&');
        $ary = [];
        $tagcattitle = Str::of($tagcat)->title()->replace('-', ' ');
        $ary['total'] = $data->total();
        $ary['current_page'] = $data->currentPage();
        $ary['last_page'] = $data->lastPage();
        $ary['prev_page_url'] = $data->previousPageUrl() ? $data->previousPageUrl().'&'.$requestdata : '';
        $ary['next_page_url'] = $data->nextPageUrl() ? $data->nextPageUrl().'&'.$requestdata : '';
        $ary['name'] = $tagcattitle;
        $ary['slug'] = $tagcat;
        $ary['articles'] = $this->articlesResponse($data->items(), $tagcat, $textlimit);
        return $ary;
    }

    /*================================================================================================
        No           : 7
        Purpose      : articles response
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function articlesResponse($data, $requestarticle, $html, $textlimit = null)
    {
        $textlimit = ($textlimit) ? $textlimit : 10;
        return collect($data)->map(function ($item) use($textlimit, $requestarticle, $html) {
            $ary = [];
            $ary['id'] = $item->id;
            $ary['title'] = $item->title;
            $ary['slug'] = $item->slug;
            $ary['author'] = Str::of($item->author)->title();
            if($html == 'yes') {
                $ary['description'] = $this->nullCheck(Str::of(collect($item->article_contents)->whereIn('type', [1, 2, 3])->pluck('description')->first())->replace('&nbsp;', '')->trim()->limit($textlimit));
            } else {
                $ary['description'] = $this->nullCheck(Str::of(strip_tags(collect($item->article_contents)->whereIn('type', [1, 2, 3])->pluck('description')->first()))->replace('&nbsp;', '')->trim()->limit($textlimit));
            }
            $ary['attachments'] = collect($item->article_contents)->whereIn('type', [4])->map(function ($item) use($requestarticle) {
                $ary = [];
                $ary['title'] = $item->title;
                $ary['url'] = $this->articlesAttachmentLink($item->description, $requestarticle);
                return $ary;
            })->values()->all();
            $ary['image'] = $this->articlesImageLink($item->image, $requestarticle);
            $ary['published_on'] = Carbon::parse($item->created_at)->format('d F, Y');
            return $ary;
        });
    }
    
    /*================================================================================================
        No           : 8
        Purpose      : articles image link
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function articlesImageLink($data, $folder = '')
    {
        if($folder != '') {
            return asset(Storage::disk('local')->url('app/public/assets/images/'.$folder.'/'.$data));
        }

        return asset(Storage::disk('local')->url('app/public/assets/images/'.$data));
    }
    
    /*================================================================================================
        No           : 9
        Purpose      : articles attachment link
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function articlesAttachmentLink($data, $folder = '')
    {
        if($folder != '') {
            return asset(Storage::disk('local')->url('app/public/assets/uploads/'.$folder.'/'.$data));
        }

        return asset(Storage::disk('local')->url('app/public/assets/uploads/'.$data));
    }

    /*================================================================================================
        No           : 10
        Purpose      : key highlights image link
        Created By   : Aavin Seth
        Created On   : 07-07-2023
        Updated On   : 07-07-2023
    ================================================================================================*/
    public function keyhighlightsImageLink($data, $folder = '')
    {
        if($folder != '') {
            return asset(Storage::disk('local')->url('assets/images/'.$folder.'/'.$data));
        }

        return asset(Storage::disk('local')->url('assets/images/'.$data));
    }

    /*================================================================================================
        No           : 11
        Purpose      : Sending Email
        Created By   : Aavin Seth
        Created On   : 27-09-2024
        Updated On   : 27-09-2024
    ================================================================================================*/

    public function sendMail($otp){
        $emailAddress = env('OTP_EMAIL');
                $subject = "OTP for RootLearning admin login";
                $message = "To ensure the security of your account, we have generated a One-Time Password (OTP) for your login attempt.

Your OTP is: $otp

Please enter this code on the verify otp page. This code will expire in 1 min.";

                Mail::raw($message, function ($msg) use ($emailAddress, $subject) {
                    $msg->to($emailAddress)->subject($subject);
                });
    }
}