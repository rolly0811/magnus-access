<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, DELETE, PUT, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: token, Content-Type, Authorization');

use Illuminate\Http\Request;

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    print_r(auth()->user());
});

Route::get('/f2f/address', 'FaceToFaceController@getAddresses');
Route::post('/f2f/authenticate', 'FaceToFaceController@authenticate');
Route::post('/f2f/confirm-attendance/{id}', 'FaceToFaceController@confirmAttendance');
Route::get('/f2f/user-details', 'FaceToFaceController@getUserDetails');
Route::get('/f2f/applicants', 'FaceToFaceController@getAttendees');
Route::get('/f2f/event-participants/{id}/{user_id}', 'FaceToFaceController@getParticipants');
Route::post('/f2f/send-application', 'FaceToFaceController@sendApplication');

Route::get('/f2f/events/{id}', 'FaceToFaceController@getEvents');
Route::post('/f2f/activation/{id}', 'FaceToFaceController@sendActivationEmail');
Route::post('/f2f/events/{id}', 'FaceToFaceController@saveEventVisits');
Route::post('/f2f/applicant-details', 'FaceToFaceController@saveApplicant');
Route::put('/f2f/applicant-details', 'FaceToFaceController@updateApplicant');
Route::post('/f2f/search-email', 'FaceToFaceController@searchApplicantByEmail');
Route::get('/f2f/applicant/resume/{id}', 'FaceToFaceController@getApplicantResume');

Route::get('/resume/{id}/parse', 'ResumeController@parseResume');
