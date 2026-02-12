<?php

namespace App\Http\Controllers\Api\v1;

use Carbon\Carbon;
use App\Models\Article;
use App\Models\Nomination;
use App\Models\Submission;
use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use App\Mail\NominationMail;
use App\Models\AnswerMaster;
// use App\Models\Resource;
// use App\Models\Tag;
// use App\Models\Topic;
use App\Models\EventGallery;
use App\Models\Organization;
use App\Models\SkillsMaster;
use Illuminate\Http\Request;
use App\Models\EventRegister;
use App\Mail\MailConfirmation;
use App\Models\SkillsQuestion;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use App\Models\QuestionAnswerMapping;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use App\Models\Admissionenquiry as Enquiry;
use App\Models\PageContent;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class ApiController extends Controller
{
    use HelperTrait;

    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Vidhi Desai
        Created On   : 07-06-2022
        Updated On   : 07-06-2022
    ================================================================================================*/
    public $internalServerErrorStatus = 500;
    public $successStatus = 200;
    public $validationErrorStatus = 400;
    public $notFound = 404;
    public $modelsNameSpace = '\\App\\Models\\';

    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Vidhi Desai
        Created On   : 07-06-2022
        Updated On   : 07-06-2022
    ================================================================================================*/
    public function __construct()
    {
        //
    }

    /*================================================================================================
        No           : 5
        Purpose      : contact us submit
        Created By   : Vidhi Desai
        Created On   : 25-10-2024
        Updated On   : 25-10-2024
    ================================================================================================*/
    public function submissions(Request $request)
    {
        DB::beginTransaction();
        try {
            $requestsubmission = $request->submission;
            if (!in_array($requestsubmission, ['submitinfo', 'contactus'])) {
                $data = (object) array();
                $message = "Invalid URL";
                return $this->errorResponse($data, $message, $this->notFound);
            }

            if ($requestsubmission == 'submitinfo') {

                $rules = [
                    'name' => 'required|max:100',
                    'email' => 'required|email',
                    'contact' => 'required|numeric',
                    'ques_answer_mapp_id' => 'required',

                ];

                $messages = [
                    'name.required' => 'Name is required',
                    'name.max' => 'Max character allowed 100',
                    'email.required' => 'Email is required',
                    'email.email' => 'Invalid Email',
                    'contact.required' => 'Contact is required',
                    'contact.numeric' => 'Invalid Contact',
                    'contact.max' => 'Invalid Contact',
                    'ques_answer_mapp_id.required' => 'Mapping Id is required',

                ];
            }


            if ($requestsubmission == 'contactus') {
                $rules = [
                    'first_name' => 'required|max:100',
                    'email' => 'required|email',
                    'organization' => 'required',
                    'any_query' => 'required',
                    'phone_number' => 'required|numeric',
                ];

                $messages = [
                    'first_name.required' => 'First Name is required',
                    'first_name.max' => 'Max character allowed 100',
                    'email.required' => 'Email is required',
                    'email.email' => 'Invalid Email',
                    'phone_number.required' => 'Contact is required',
                    'phone_number.numeric' => 'Invalid Contact',
                    'any_query.required' => 'Message is required',
                    'organization.required' => 'Organization is required',
                ];
            }


            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                $message = 'Validation Error';
                return $this->errorResponse($validator->errors(), $message, $this->validationErrorStatus);
            }

            if ($requestsubmission == 'submitinfo') {

                $data = [
                    'name' => $request->name,
                    'email' => $request->email,
                    'mobile' => $request->contact,
                    'ques_answer_mapp_id' => $request->ques_answer_mapp_id,
                    'type' => 2,
                ];
            }


            if ($requestsubmission == 'contactus') {
                $data = [
                    'name' => $request->first_name,
                    'email' => $request->email,
                    'mobile' => $request->phone_number,
                    'organization' => $request->organization,
                    'any_query' => $request->any_query,
                    'type' => 1,
                ];
            }

            if (count($data) == 0) {
                DB::rollback();
                $data = (object) array();
                return $this->errorResponse($data, 'Something went wrong!', $this->internalServerErrorStatus);
            }

            Submission::create($data);

            DB::commit();
            $fdata = (object) array();
            return $this->successResponse($fdata, 'Form Submited', $this->successStatus);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    /*================================================================================================
        No           : 6
        Purpose      : OTP send
        Created By   : SATYAM TRIPATHI
        Created On   : 31-01-2024
        Updated On   : 31-01-2024
    ================================================================================================*/
    public function sendOtp(Request $request)
    {
        // Your SMS Country API credentials
        $apiKey = 123456;
        $secretKey = 123456;
        $senderId =  123456;
        // $apiKey = env('SMS_COUNTRY_AUTH_KEY');
        // $secretKey = env('SMS_COUNTRY_AUTH_TOKEN');
        // $senderId = env('SMS_COUNTRY_SENDER_ID');


        $rules = [
            'mobilenumber' => 'required|numeric'
        ];

        $messages = [
            'mobilenumber.required' => 'Mobile number is required',
            'mobilenumber.numeric' => 'Invalid Contact'

        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $message = 'Validation Error';
            return $this->errorResponse($validator->errors(), $message, $this->validationErrorStatus);
        }

        // Recipient's mobile number
        $mobileNumber = $request->mobilenumber;

        // Generate a random 6-digit OTP
        $otp = rand(100000, 999999);

        $enquiry = Enquiry::create([
            'mobile' => $mobileNumber,
            'sendotp' => $otp
        ]);

        // SMS Country API endpoint
        $apiUrl = 'https://restapi.smscountry.com/v0.1/Accounts/' . $apiKey . '/SMSes/';

        // Prepare data for POST request
        $data = [
            'Text' => "Dear Applicant, $otp is OTP to verify mobile number RootLearning",
            'Number' => $mobileNumber,
            'SenderId' => $senderId,
        ];

        // Make HTTP request using Laravel's Http facade
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode("$apiKey:$secretKey"),
            'Content-Type' => 'application/json',
        ])->post($apiUrl, $data);

        // Process the response
        if ($response->failed()) {
            // Handle request failure
            return $this->successResponse('', 'Failed to send request.', $this->successStatus);
        } else {
            $responseData = $response->json(); // Get the response as JSON
            if (isset($responseData['Message']) && strpos($responseData['Message'], 'Request malformed') !== false) {
                //echo "Request malformed. Response: " . json_encode($responseData);
                return $this->successResponse($responseData, 'Request malformed. Response:', $this->successStatus);
            } else {
                return $this->successResponse($responseData, 'OTP sent successfully!', $this->successStatus);
            }
        }
    }


    /*================================================================================================
        No           : 11
        Purpose      : Nonimate user by Events
        Created By   : Vidhi Desai
        Created On   : 28-10-2024
        Updated On   : 28-10-2024
    ================================================================================================*/
    public function NominateUser(Request $request)
    {

        DB::beginTransaction();
        try {

            $rules = [
                'name' => 'required|max:50',
                'emails' => 'required|string',
                'organization' => 'required|max:100',
                'article_id' => 'required|exists:articles,id',

            ];

            $messages = [
                'name.required' => 'Name is required',
                'name.max' => 'Max character allowed 100',
                'emails.required' => 'Email is required',
                'emails.string' => 'Emails must be a string of valid email addresses separated by commas',
                'organization.required' => 'organization is required',
                'article_id.required' => 'Event_id is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                $message = 'Validation Error';
                return $this->errorResponse($validator->errors(), $message, $this->validationErrorStatus);
            }
            $emails = array_map('trim', explode(',', $request->emails));
            foreach ($emails as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $this->errorResponse([], "Invalid Email: $email", $this->validationErrorStatus);
                }
            }

            $emailString = implode(',', $emails);

            $data = [
                'name' => $request->name,
                'emails' => $emailString,
                'organization' => $request->organization,
                'article_id' => $request->article_id,
            ];

            Nomination::create($data);
            $articleDetails = Article::select('title', 'start_time', 'start_date')
                ->where('id', $data['article_id'])
                ->first();
            if ($articleDetails) {
                // Include article details in the email
                $data['article_title'] = $articleDetails->title;
                $data['start_date'] = Carbon::parse($articleDetails->start_date)->format('Y-m-d');
                $data['start_time'] = Carbon::parse($articleDetails->start_time)->format('h:i a');

                Mail::to($emails)->send(new NominationMail($data));
            } else {
                return response()->json(['success' => false, 'message' => 'Article details not found.'], 404);
            }
            DB::commit();
            $fdata = (object) array();
            return $this->successResponse($fdata, 'Form Submited', $this->successStatus);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }
    /*================================================================================================
        No           : 12
        Purpose      : Register users by Events
        Created By   : Vidhi Desai
        Created On   : 28-10-2024
        Updated On   : 28-10-2024
    ================================================================================================*/
    public function RegisterUser(Request $request)
    {
        DB::beginTransaction();
        try {

            $rules = [
                'fname' => 'required|max:50',
                'lname' => 'required|max:50',
                'email' => 'required|email',
                'mobile' => 'nullable|numeric',
                'organization_name' => 'nullable|max:100',
                'organization_id' => 'nullable|exists:organizations,id',
                'article_id' => 'required|exists:articles,id',

            ];

            $messages = [
                'fname.required' => 'First Name is required',
                'fname.max' => 'Max character allowed 50',
                'lname.required' => 'Last Name is required',
                'lname.max' => 'Max character allowed 50',
                'email.required' => 'Email is required',
                'email.string' => 'Emails must be a string of valid email addresses separated by commas',
                'mobile.numeric' => 'Mobile number must be Valid number',
                // 'mobile.required' => 'Mobile number required',
                'article_id.required' => 'Event_id is required'

            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                $message = 'Validation Error';
                return $this->errorResponse($validator->errors(), $message, $this->validationErrorStatus);
            }

            $data = [
                'fname' => $request->fname,
                'lname' => $request->lname,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'organization_name' => $request->organization_name,
                'organization_id' => $request->organization_id,
                'article_id' => $request->article_id,
            ];

            EventRegister::create($data);
            $articleDetails = Article::select('title', 'start_time', 'start_date')
                ->where('id', $data['article_id'])
                ->first();
            if ($articleDetails) {
                // Include article details in the email
                $data['article_title'] = $articleDetails->title;
                $data['start_date'] = Carbon::parse($articleDetails->start_date)->format('Y-m-d');
                $data['start_time'] = Carbon::parse($articleDetails->start_time)->format('h:i a');

                // $data['start_date'] = $articleDetails->start_date;

                Mail::to($data['email'])->send(new MailConfirmation($data));
            } else {
                return response()->json(['success' => false, 'message' => 'Article details not found.'], 404);
            }
            // Mail::to($data['email'])->send(new MailConfirmation($data));
            DB::commit();
            $fdata = (object) array();
            return $this->successResponse($fdata, 'Register for Event Successfully ', $this->successStatus);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    /*================================================================================================
        No           : 13
        Purpose      : Banner Listing
        Created By   : Vidhi Desai
        Created On   : 07-11-2024
        Updated On   : 07-11-2024
    ================================================================================================*/

    public function fetchbanner()
    {
        $banner = EventGallery::select('title', 'image', 'meta_title', 'meta_keywords', 'meta_description', 'focus_phrase', 'canonical_url', 'schema', 'seo_image_name', 'seo_alt_text', 'seo_image_title')->where('status', 1)->get();
        $banner->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/eventgallery/' . $item->image)
                : null;
            // $item->image_url = url('storage/assets/images/eventgallery/' . $item->image);
            return $item;
        });
        return response()->json($banner);
    }

    /*================================================================================================
        No           : 14
        Purpose      : Banner Listing
        Created By   : Vidhi Desai
        Created On   : 15-11-2024
        Updated On   : 15-11-2024
    ================================================================================================*/

    public function fetchmainbanner()
    {
        $mainbanner = Article::select('id', 'title', 'image', 'video_url', 'meta_title', 'meta_tags', 'meta_description', 'focus_phrase', 'canonical_url', 'schema', 'seo_image_name', 'seo_alt_text', 'seo_image_title')
            ->where('status', 1)->where('type', 1)
            ->with(['article_contents' => function ($query) {
                $query->select('article_id', 'description');
            }])
            ->get();

        $mainbanner->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/mainbanner/' . $item->image)
                : null;
            // $item->image_url = url('storage/assets/images/mainbanner/' . $item->image);
            $item->description = $item->content->description ?? null;
            unset($item->content);
            return $item;
        });

        return response()->json($mainbanner);
    }
    /*================================================================================================
        No           : 15
        Purpose      : Event Listing
        Created By   : Vidhi Desai
        Created On   : 18-11-2024
        Updated On   : 18-11-2024
    ================================================================================================*/

    public function fetchEventsData()
    {
        $event_data = Article::select('id', 'title', 'image', 'start_date', 'end_date', 'start_time', 'end_time', 'meta_title', 'meta_tags', 'meta_description', 'focus_phrase', 'canonical_url', 'schema', 'seo_image_name', 'seo_alt_text', 'seo_image_title')
            ->where('status', 1)->where('type', 2)
            ->where('start_date', '>=', Carbon::today())
            ->with(['article_contents' => function ($query) {
                $query->select('article_id', 'description');
            }])
            ->orderBy('start_date', 'asc')
            ->get();

        $event_data->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/UpcomingEvents/' . $item->image)
                : null;
            // $item->image_url = url('storage/assets/images/academics/' . $item->image);
            $item->description = $item->content->description ?? null;
            $item->formatted_start_date = Carbon::parse($item->start_date)->format('M d');
            $item->formatted_start_date_day = Carbon::parse($item->start_date)->format('D,M d');
            $item->about_us = $item->articleAboutUsMappings->pluck('about_event');
            unset($item->articleAboutUsMappings);
            unset($item->content);
            return $item;
        });

        return response()->json($event_data);
    }

    /*================================================================================================
        No           : 15
        Purpose      : Events by Id
        Created By   : Vidhi Desai
        Created On   : 18-11-2024
        Updated On   : 18-11-2024
    ================================================================================================*/

    public function SpecficEvents(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'id' => 'required|integer',
            ];
            $messages = [
                'id.required' => 'Event id is required',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $eventId = $request->input('id');

            $query = Article::select('id', 'title', 'image', 'start_date', 'end_date', 'start_time', 'end_time', 'meta_title', 'meta_tags', 'meta_description', 'focus_phrase', 'canonical_url', 'schema', 'seo_image_name', 'seo_alt_text', 'seo_image_title')
                ->where('status', 1)
                ->where('type', 2)

                ->with(['article_contents' => function ($query) {
                    $query->select('article_id', 'description');
                }])
                ->orderBy('start_date', 'asc');

            if ($eventId) {
                $query->where('id', $eventId);
            }

            $event_data = $query->get();

            $event_data->map(function ($item) {
                $startDateTime = Carbon::parse($item->start_date)->format('D, M d,  A');

                $start_time = Carbon::parse($item->start_time)->format('g:i A T');
                $end_time = Carbon::parse($item->end_time)->format('g:i A T');
                $formattedDateTime = "{$startDateTime} ,  {$start_time} - {$end_time}";
                $item->image_url = $item->image
                    ? Storage::disk('s3')->url('assets/images/UpcomingEvents/' . $item->image)
                    : null;
                // $item->image_url = url('storage/assets/images/UpcomingEvents/' . $item->image);
                $item->description = $item->article_contents->isNotEmpty()
                    ? $item->article_contents->first()->description
                    : null;
                $item->formatted_time_location = $formattedDateTime;
                // $shareUrl = url("events/{$item->id}?title=" . urlencode($item->title) . "&description=" . urlencode($item->description));
                // $item->share_links = [
                //     'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($shareUrl),
                //     'twitter' => "https://twitter.com/intent/tweet?text=" . urlencode($item->title) . 
                //                 "&url=" . urlencode($shareUrl),
                //     'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($shareUrl),
                // ];
                $item->about_us = $item->articleAboutUsMappings->pluck('about_event');
                unset($item->articleAboutUsMappings);
                unset($item->article_contents);
                return $item;
            });

            if ($eventId && $event_data->isEmpty()) {
                return response()->json(['message' => 'Event not found'], 404);
            }
            DB::commit();
            return response()->json($event_data);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }
    /*================================================================================================
        No           : 16
        Purpose      : Organization List
        Created By   : Vidhi Desai
        Created On   : 20-11-2024
        Updated On   : 20-11-2024
    ================================================================================================*/

    public function organizationlist()
    {
        $organization = Organization::select('id', 'name', 'status')->where('status', 1)->get();
        return $organization;
    }


    /*================================================================================================
        No           : 17
        Purpose      : Event Listing - Past Events
        Created By   : Vidhi Desai
        Created On   : 21-11-2024
        Updated On   : 21-11-2024
    ================================================================================================*/

    public function pastevents()
    {
        $event_data = Article::select('id', 'title', 'image', 'start_date', 'end_date', 'start_time', 'end_time', 'meta_title', 'meta_tags', 'meta_description', 'focus_phrase', 'canonical_url', 'schema', 'seo_image_name', 'seo_alt_text', 'seo_image_title')
            ->where('status', 1)->where('type', 2)
            ->where('end_date', '<', Carbon::today())
            ->with(['article_contents' => function ($query) {
                $query->select('article_id', 'description');
            }])
            ->orderBy('end_date', 'desc')
            ->get();

        $event_data->map(function ($item) {
            // $item->image_url = url('storage/assets/images/UpcomingEvents/' . $item->image);
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/UpcomingEvents/' . $item->image)
                : null;
            $item->description = $item->content->description ?? null;
            $item->formatted_end_date = Carbon::parse($item->end_date)->format('M d');
            $item->formatted_end_date_day = Carbon::parse($item->end_date)->format('D,M d');
            $item->about_us = $item->articleAboutUsMappings->pluck('about_event');
            unset($item->articleAboutUsMappings);
            unset($item->content);
            return $item;
        });

        return response()->json($event_data);
    }


    /*================================================================================================
        No           : 18
        Purpose      : Self Assessment listing
        Created By   : Vidhi Desai
        Created On   : 25-11-2024
        Updated On   : 25-11-2024
    ================================================================================================*/

    public function SelfAssessmentListing()
    {
        $assestment = SkillsMaster::select('id', 'name', 'status')
            ->where('status', 1)->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($assestment);
    }

    /*================================================================================================
        No           : 19
        Purpose      : Self Assessment Form
        Created By   : Vidhi Desai
        Created On   : 25-11-2024
        Updated On   : 25-11-2024
    ================================================================================================*/

    public function SelfAssessmentForm(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'id' => 'required|integer',
            ];
            $messages = [
                'id.required' => 'Event id is required',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'message' => 'Oops! Few of the details seems to be incomplete.', 'errors' => $validator->errors()]);
            }

            $assestmentId = $request->input('id');

            $skillsMaster = SkillsMaster::with(['skills_questions' => function ($query) {
                $query->where('status', 1)->whereNull('deleted_at')->orderBy('created_at', 'desc');
            }])
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->where('id', $assestmentId)
                ->first();

            if (!$skillsMaster) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Skills master not found',
                ]);
            }
            DB::commit();
            return response()->json(['skills_master' => $skillsMaster]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = (object) array();
            $message = $exception->getMessage();
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }


    /*================================================================================================
        No           : 20
        Purpose      : Self Assessment Answer data
        Created By   : Vidhi Desai
        Created On   : 25-11-2024
        Updated On   : 25-11-2024
    ================================================================================================*/

    public function SelfAssessmentAnswerListing()
    {
        $assestment = AnswerMaster::select('id', 'answers', 'score')
            ->whereNull('deleted_at')
            ->get();
        return response()->json($assestment);
    }

    /*================================================================================================
        No           : 20
        Purpose      : Self Assessment form Submisson
        Created By   : Vidhi Desai
        Created On   : 25-11-2024
        Updated On   : 25-11-2024
    ================================================================================================*/
    public function SelfAssessmentSubmission(Request $request)
    {
        DB::beginTransaction();

        try {
            $rules = [
                'assessment_id' => 'required|integer|exists:skills_masters,id',
                // 'answers' => 'required|array',
                // 'answers.*.skills_questions_id' => 'required|integer|exists:skills_questions,id',
                // 'answers.*.answer_masters_id' => 'required|integer|exists:answer_masters,id',
                // 'answers.*.score' => 'required|string|max:191',
                'score' => 'required',
            ];

            $messages = [
                'assessment_id.required' => 'Assessment ID is required',
                'score.required' => 'Score is required',
                // 'answers.required' => 'Answers are required',
                // 'answers.*.skills_questions_id.required' => 'Skills question ID is required for each answer',
                // 'answers.*.answer_masters_id.required' => 'Answer master ID is required for each answer',
                // 'answers.*.score.required' => 'Score is required for each answer',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Validation error',
                    'errors' => $validator->errors(),
                ]);
            }

            $assessmentId = $request->input('assessment_id');
            // $answers = $request->input('answers');
            $answers = $request->input('score');

            $createdMappings = [];
            // foreach ($answers as $answer) {
            $createdMappings[] = QuestionAnswerMapping::create([
                'skills_id' => $assessmentId,
                // 'skills_questions_id' => $answer['skills_questions_id'],
                // 'answer_masters_id' => $answer['answer_masters_id'],
                // 'score' => $answers['score'],
                'score' => $answers,
                'status' => '1',
            ]);
            // }
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data successfully stored',
                'data' => $createdMappings,
            ]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            return response()->json([
                'status' => 'failed',
                'message' => 'Model not found',
                'error' => $exception->getMessage(),
            ], 404);
        } catch (\Exception $exception) {
            DB::rollback();
            return response()->json([
                'status' => 'failed',
                'message' => 'Error storing data',
                'error' => $exception->getMessage(),
            ], 500);
        } catch (\Throwable $exception) {
            DB::rollback();
            return response()->json([
                'status' => 'failed',
                'message' => 'Unexpected error occurred',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }


    /*================================================================================================
        No           : 21
        Purpose      : Fetch Data of ABOUT Us
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/

    public function FetchAboutUsData()
    {
        $aboutus = PageContent::where('type', 1)->select('title', 'image', 'seo_alt_text', 'seo_image_name', 'seo_image_title')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->get();
        $aboutus->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/aboutus/' . $item->image)
                : null;
            return $item;
        });
        return response()->json($aboutus);
    }
    /*================================================================================================
        No           : 21
        Purpose      : Fetch Data of Resource hub
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/

    public function FetchResourceData()
    {
        $resource = PageContent::where('type', 3)->select('title', 'image', 'seo_alt_text', 'seo_image_name', 'seo_image_title')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->get();
        $resource->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/resource/' . $item->image)
                : null;
            return $item;
        });
        return response()->json($resource);
    }
    /*================================================================================================
        No           : 21
        Purpose      : Fetch Data of Contact us
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/

    public function FetchContactUsData()
    {
        $contact_us = PageContent::where('type', 2)->select('title', 'image', 'seo_alt_text', 'seo_image_name', 'seo_image_title')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->get();
        $contact_us->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/contactus/' . $item->image)
                : null;
            return $item;
        });
        return response()->json($contact_us);
    }
    /*================================================================================================
        No           : 21
        Purpose      : Fetch Data of Learning Page
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/

    public function FetchLearningData()
    {
        $learning = PageContent::where('type', 5)->select('title', 'image', 'seo_alt_text', 'seo_image_name', 'seo_image_title')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->get();
        $learning->map(function ($item) {
            $item->image_url = $item->image
                ? Storage::disk('s3')->url('assets/images/upcomingeventmain/' . $item->image)
                : null;
            return $item;
        });
        return response()->json($learning);
    }
}
