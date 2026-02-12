<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use App\Models\EventRegister;
use App\Exports\RegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class RegisterEventExport extends Controller
{
    use HelperTrait;

    public function index(){
        $data['event_registers'] = EventRegister::orderBy('id','desc')->paginate(10);
        return view('admin.protected.eventregister', $data);
    }

    public function eventregisterdownload(Request $request){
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
        $event_registers = EventRegister::with(['organization', 'article'])
        ->whereBetween('created_at', [$date1, $date2])
        ->select('fname', 'lname', 'email', 'mobile', 'organization_name', 'organization_id', 'article_id', DB::raw('DATE_FORMAT(created_at, "%d-%m-%Y") as created_date'))
        ->get()
        ->map(function ($event_register) {
            if ($event_register->organization_id) {
                $event_register->organization_name = $event_register->organization ? $event_register->organization->name : 'Unknown';
            } else {
                $event_register->organization_name = $event_register->organization_name;
            }

            if ($event_register->article_id) {
                $event_register->article_name = $event_register->article ? $event_register->article->title : 'Unknown';
            }

            return $event_register;
        });

        // $event_registers = EventRegister::whereBetween('created_at', [$date1, $date2])->select('fname' ,'lname', 'email','mobile', 'organization_name','article_id', \DB::raw('DATE_FORMAT(created_at, "%d-%m-%Y") as created_date'))->get();
        return Excel::download(new RegisterExport($event_registers), 'RegisterEvent.xlsx');
    }
}
