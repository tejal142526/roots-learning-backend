<?php

use App\Exports\RegisterExport;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AcademicsController;
use App\Http\Controllers\EventGalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\KeyHighlightsController;
// use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\SubmissionsController;
use App\Http\Controllers\Admissionenquiry;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\HomePagePopUpController;
use App\Http\Controllers\NominationEventExport;
use App\Http\Controllers\RegisterEventExport;
use App\Http\Controllers\ResourseController;
use App\Http\Controllers\SkillsAssetmentController;
use App\Http\Controllers\UpcomingEventMainController;
use App\Models\EventRegister;
use Faker\ORM\CakePHP\Populator;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth:sanctum', 'check.otp',config('jetstream.auth_session'),'verified','prevent-back-history'])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    Route::get('/', [HomeController::class, 'index'])->name('index');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::resource('skillsassetment', SkillsAssetmentController::class);
    Route::post('skillsassetment/{skillsassetment}/status', [SkillsAssetmentController::class, 'status'])->name('skillsassetment.status');
    

    Route::resource('mainbanner', NewsController::class);
    Route::post('mainbanner/{news}/status', [NewsController::class, 'status'])->name('mainbanner.status');

    Route::resource('blogs', KeyHighlightsController::class);
    Route::post('blogs/{keyhighlights}/status', [KeyHighlightsController::class, 'status'])->name('blogs.status');

    Route::resource('banner', EventGalleryController::class);
    Route::post('banner/{eventgallery}/status', [EventGalleryController::class, 'status'])->name('banner.status');

    Route::resource('aboutus', AboutUsController::class);
    Route::post('aboutus/{aboutus}/status', [AboutUsController::class, 'status'])->name('aboutus.status');

    Route::resource('homepage', HomepageController::class);
    Route::post('homepage/{homepage}/status', [HomepageController::class, 'status'])->name('homepage.status');

    Route::resource('upcomingeventmain', UpcomingEventMainController::class);
    Route::post('upcomingeventmain/{upcomingeventmain}/status', [UpcomingEventMainController::class, 'status'])->name('upcomingeventmain.status');

    Route::resource('contactus', ContactUsController::class);
    Route::post('contactus/{contactus}/status', [ContactUsController::class, 'status'])->name('contactus.status');

    Route::resource('resource', ResourseController::class);
    Route::post('resource/{resource}/status', [ResourseController::class, 'status'])->name('resource.status');

    Route::resource('upcomingevent', AcademicsController::class);
    Route::post('upcomingevent/{academic}/status', [AcademicsController::class, 'status'])->name('upcomingevent.status');
    Route::get('/eventregister', [AcademicsController::class, 'eventregister'])->name('eventregister');
    Route::get('/nominateduser', [AcademicsController::class, 'nominateduser'])->name('nominateduser');

    Route::get('/contactenquiry', [Admissionenquiry::class, 'index'])->name('contactenquiry.index');

    Route::resource('homepagepopup', HomePagePopUpController::class);
    Route::post('homepagepopup/{homepagepopup}/status', [HomePagePopUpController::class, 'status'])->name('homepagepopup.status');

    Route::resource('/media', MediaController::class);
    Route::prefix('submissions/{submission}')->controller(SubmissionsController::class)->group(function () {
    Route::get('/', 'index')->name('submissions.index');

   
    });
    Route::get('verify-otp', [OtpController::class, 'view'])->name('otp.show')->withoutMiddleware('check.otp')->middleware('verify.otp');
    Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('otp.verify')->withoutMiddleware('check.otp');
    Route::get('/resend-otp', [OtpController::class, 'resendOtp'])->name('otp.resend')->withoutMiddleware('check.otp');
});
// Route::get('/key-highlight/{slug}', [KeyHighlightsController::class, 'keyhighlightdetail']);
Route::post('/admissionenquiry/download', [Admissionenquiry::class, 'admissiondownload']);
Route::post('/eventregister/download', [RegisterEventExport::class, 'eventregisterdownload']);
Route::post('/eventnomination/download', [NominationEventExport::class, 'eventnominationdownload']);
Route::get('/send-otp', [Admissionenquiry::class, 'sendOtp']);
