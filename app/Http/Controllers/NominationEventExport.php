<?php

namespace App\Http\Controllers;

use App\Exports\NominationExport;
use DB;
use Carbon\Carbon;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use App\Models\EventRegister;
use App\Exports\RegisterExport;
use App\Models\Nomination;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class NominationEventExport extends Controller
{
    use HelperTrait;
    
    public $internalServerErrorStatus = 500;
    public $successStatus = 200;
    public $validationErrorStatus = 400;
    public $notFound = 404;

    public function index()
    {
        $data['nominate_user'] = Nomination::orderBy('id', 'desc')->paginate(10);
        return view('admin.protected.nominateduser', $data);
    }

    public function eventnominationdownload(Request $request)
    {
        $rules = [
            'date1' => 'required|date',
            'date2' => 'required|date'
        ];

        $messages = [];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $this->createMessageResponse(True, 'Validation Error', $validator->errors(), $this->validationErrorStatus);
        }

        $date1 = $request->date1;
        $date2 = $request->date2;

        $date1 = Carbon::parse($date1)->startOfDay();
        $date2 = Carbon::parse($date2)->endOfDay();
        $nominate_users = Nomination::with(['article'])
            ->whereBetween('created_at', [$date1, $date2])
            ->select('name', 'emails', 'organization', 'article_id', DB::raw('DATE_FORMAT(created_at, "%d-%m-%Y") as created_date'))
            ->get()
            ->map(function ($nominate_user) {
                if ($nominate_user->article_id) {
                    $nominate_user->article_name = $nominate_user->article ? $nominate_user->article->title : 'Unknown';
                } else {
                    $nominate_user->article_name = 'N/A';
                }
                return $nominate_user;
            });

        return Excel::download(new NominationExport($nominate_users), 'EventNominatedUser.xlsx');
    }
}
