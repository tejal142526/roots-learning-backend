<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Tag;
use App\Models\Article;
use App\Models\Resource;
use App\Models\Nomination;
use App\Models\Submission;
use Illuminate\Http\Request;
use App\Models\EventRegister;
use App\Models\Admissionenquiry;

class HomeController extends Controller
{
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
    public function index()
    {
        $data['articles'] = Article::where('type', 2)->where('start_date', '>=', Carbon::today())->count();
        $data['resource'] = Resource::count();
        $data['contact_us'] = Submission::where('type', 1)->count();
        $data['nominate_user'] = Nomination::count();
        $data['register_user'] = EventRegister::count();
        return view()->first(['admin.protected.dashboard', 'admin.protected.dashboard'], $data);
    }
}
