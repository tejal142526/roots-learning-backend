<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\Submission;

use App\Traits\HelperTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AdmissionEnquiryExport;
use App\Models\Admissionenquiry as enquiry;

class Admissionenquiry extends Controller
{
    use HelperTrait;

    public $internalServerErrorStatus = 500;
    public $successStatus = 200;
    public $validationErrorStatus = 400;
    public $notFound = 404;

    
    public function index(){
        $data['admissionenquiries'] = Submission::where('type','1')->orderBy('id','desc')->paginate(10);
        return view('admin.protected.admissionenquiry', $data);
    }

    public function admissiondownload(Request $request){
        $rules = [
            'date1' => 'required|date',
            'date2' => 'required|date'
        ];

        $messages = [

        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if($validator->fails()) {
            return $this->createMessageResponse(True, 'Validation Error', $validator->errors(), $this->validationErrorStatus);
        }

        $date1 = $request->date1;
        $date2 = $request->date2;

        $date1 = Carbon::parse($date1)->startOfDay();
        $date2 = Carbon::parse($date2)->endOfDay();
        $admissiondata = Submission::whereBetween('created_at', [$date1, $date2])->select('name' ,'email', 'mobile', 'organization', 'any_query', \DB::raw('DATE_FORMAT(created_at, "%d-%m-%Y") as created_date'))->get();

        return Excel::download(new AdmissionenquiryExport($admissiondata), 'contact_enquiry.xlsx');
    }


}
