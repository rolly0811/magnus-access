<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use App\School;

class SchoolAccessController extends Controller
{
    public function getApplicants() {
        $details = School::find(Auth::user()->school_id);
        $applicants = DB::select('SELECT a.*, u.id as user_id, u.email, u.contact_no, u.status, (SELECT COUNT(id) 
            FROM virtual_event_rooms WHERE applicant_in=1 AND applicant_user_id=u.id) as applications, (SELECT COUNT(id) FROM virtual_event_rooms 
            WHERE applicant_user_id=u.id AND date_hired IS NOT NULL) as hired FROM applicants as a LEFT JOIN users as u ON u.id=a.user_id 
            WHERE u.school_id=' . Auth::user()->school_id);

        return response()->json([
            'applicants' => $applicants,
            'details' => $details
        ], 200, [], JSON_NUMERIC_CHECK);
    }
}
