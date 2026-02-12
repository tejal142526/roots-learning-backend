<?php

namespace App\Http\Controllers;

use DB;
use Validator;
use App\Traits\HelperTrait;
use App\Models\Submission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubmissionsController extends Controller
{
    use HelperTrait;

    /*================================================================================================
        No           : 1
        Purpose      : default initialize
        Created By   : Aavin Seth
        Created On   : 08-06-2022
        Updated On   : 08-06-2022
    ================================================================================================*/
    

    /*================================================================================================
        No           : 2
        Purpose      : Constructor
        Created By   : Aavin Seth
        Created On   : 08-06-2022
        Updated On   : 08-06-2022
    ================================================================================================*/
    public function __construct()
    {
        
    }

    /*================================================================================================
        No           : 3
        Purpose      : homepage
        Created By   : Aavin Seth
        Created On   : 08-06-2022
        Updated On   : 08-06-2022
    ================================================================================================*/
    public function index(Request $request)
    {
        $submissiontype = $request->submission;
        if(in_array($submissiontype, ['admission-form', 'book-visit', 'newsletter', 'startups'])) {
            $type = 0;
            switch ($submissiontype) {
                case 'admission-form':
                    $type = 1;
                    break;
                
                case 'book-visit':
                    $type = 2;
                    break;
                
                case 'newsletter':
                    $type = 3;
                    break;
                
                case 'startups':
                    $type = 4;
                    break;
                
                default:
                    $type = 0;
                    break;
            }
            $data['submissions'] = Submission::where('type', $type)->orderBy('id','desc')->paginate(10);
            return view()->first(['admin.protected.submissions.'.$submissiontype, 'admin.protected.submissions.'.$submissiontype], $data);
        } else {
            abort(404);
        }
    }
}
