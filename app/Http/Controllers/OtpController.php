<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OtpController extends Controller
{
    use HelperTrait;

    public $internalServerErrorStatus = 500;
    public $successStatus = 200;
    public $validationErrorStatus = 400;
    public $notFound = 404;

    public function view(){
        return view('otpverify');
    }

    public function verifyOtp(Request $request){
        DB::beginTransaction();

        try{

            $rules = [
                'otp_number' => 'required'
            ];

            $messages = [
                'otp_number.required' => 'OTP is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                $notification = [
                    'message' => $validator->errors()->first(),
                    'alert-type' => 'error'
                ];
            
                return redirect()->back()->with($notification);
            }

            $otp = $request->input('otp_number');
            $user = auth()->user();
            // Log::debug('Verify Otp is being executed.');


            if($otp == $user->otp){
                $differenceInMinutes = Carbon::now()->diffInMinutes($user->created_otp_timestamp); 

                if($differenceInMinutes < 1) {
                    $user->otp_verified = 1;
                    $user->save();
                } else {

                    $notification = [
                        'message' => 'The OTP has expired',
                        'alert-type' => 'error'
                    ];

                    DB::rollBack();
    
                    return redirect()->back()->with($notification);

                }
            } else {

                $notification = [
                    'message' => 'Otp is not correct',
                    'alert-type' => 'error'
                ];
                DB::rollBack();
    
                return redirect()->back()->with($notification);
                // return $this->errorResponse([], "Otp not correct", $this->internalServerErrorStatus);
            }

            DB::commit();
            session(['otp_verification_needed' => true, 'user_id' => $user->id]);
            return redirect()->route('dashboard');

        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $data = (object) array();
            // $message = $this->modelNotFoundException($exception->getModel());
            // return $this->errorResponse($data, $message, $this->validationErrorStatus);
            $notification = [
                'message' => 'Something went wrong',
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notification);

        } catch (ValidationException $e) {
            DB::rollback();
            $notification = [
                'message' => $e->validator->errors()->first(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notification);
            
        } catch (\Exception $exception) {
            DB::rollback();
            $notification = [
                'message' => 'Something went wrong',
                'alert-type' => 'error'
            ];
        
            return redirect()->back()->with($notification);
        }
    }

    public function resendOtp(Request $request){
        DB::beginTransaction();

        try {

            $user = auth()->user();
    
            if ($user) {
                $otp = rand(100000, 999999);
                $user->otp = $otp;
                $user->created_otp_timestamp = Carbon::now();
                $user->save();

                $this->sendMail($otp);

                $notification = array(
                    'message' => 'OTP sent successfully',
                    'alert-type' => 'success'
                );

                DB::commit();

                return redirect()->back()->with($notification);

            } else {
                $notification = array(
                    'message' => 'User not found',
                    'alert-type' => 'error'
                );

                return redirect()->back()->with($notification);
            }

        } catch (ModelNotFoundException $exception) {
            DB::rollback();

            $notification = [
                'message' => 'Something went wrong',
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notification);
        } catch (\Exception $exception) {
            DB::rollback();

            $notification = [
                'message' => 'Something went wrong',
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notification);
        } catch (\Throwable $exception) {
            DB::rollback();

            $notification = [
                'message' => 'Something went wrong',
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notification);
        }
    }
}
