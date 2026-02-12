<?php

use App\Http\Controllers\Api\v1\ApiController AS v1ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admissionenquiry;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); */

Route::prefix('v1')->controller(v1ApiController::class)->group(function () {
    Route::prefix('articles')->group(function () {
        Route::get('{article}', 'commonarticles')->name('articles');
        Route::get('{article}/{slug}', 'article')->name('article');
    });
    // Route::get('news', 'commonarticles')->name('newsarticle');
    // Route::get('news/{article}', 'article');
    // Route::get('academics', 'commonarticles')->name('tagsarticle');
    // Route::get('topics', 'contactustopic');
    Route::post('submissions/{submission}', 'submissions')->name('submissions.submit');
    Route::post('NominateUser', 'NominateUser')->name('NominateUser');
    Route::post('RegisterUser', 'RegisterUser')->name('RegisterUser');
    Route::get('fetchbanner', 'fetchbanner')->name('fetchbanner');
    Route::get('fetchmainbanner', 'fetchmainbanner')->name('fetchmainbanner');
    Route::get('fetchEventsData', 'fetchEventsData')->name('fetchEventsData');
    Route::post('SpecficEvents', 'SpecficEvents')->name('SpecficEvents');
    Route::get('organizationlist', 'organizationlist')->name('organizationlist');
    Route::get('pastevents', 'pastevents')->name('pastevents');
    Route::get('SelfAssessmentListing', 'SelfAssessmentListing')->name('SelfAssessmentListing');
    Route::post('SelfAssessmentForm', 'SelfAssessmentForm')->name('SelfAssessmentForm');
    Route::get('SelfAssessmentAnswerListing', 'SelfAssessmentAnswerListing')->name('SelfAssessmentAnswerListing');
    Route::post('SelfAssessmentSubmission', 'SelfAssessmentSubmission')->name('SelfAssessmentSubmission');
    Route::get('FetchAboutUsData', 'FetchAboutUsData')->name('FetchAboutUsData');
    Route::get('FetchResourceData', 'FetchResourceData')->name('FetchResourceData');
    Route::get('FetchContactUsData', 'FetchContactUsData')->name('FetchContactUsData');
    Route::get('FetchLearningData', 'FetchLearningData')->name('FetchLearningData');

    // Route::post('sendotp', 'sendOtp');
    // Route::post('storeadmissionenquiry', 'storeadmissionenquiry');
    // Route::get('about-us-key-highlights', 'aboutus');
    // Route::get('key-highlight/{slug}', 'keyhighlightdetail');
    // Route::get('all-key-highlights', 'allkeyhighlights');
    // Route::get('all-event-gallery', 'alleventgallery');
    

});
