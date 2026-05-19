<?php

namespace App\Http\Controllers;

use App\Applicant;
use App\ApplicantEducation;
use App\ApplicantEligibility;
use App\ApplicantExperience;
use App\ApplicantOccupationIndustry;
use App\ApplicantPresentAddress;
use App\ApplicantTraining;
use Illuminate\Http\Request;
use App\Services\VirtualEventService;
use App\Services\ApplicantService;
use App\TemporaryUser;
use App\EventVisitor;
use App\VirtualEventRoom;
use App\JobVacancy;
use App\Province;
use App\City;
use App\School;
use App\User;
use App\VirtualEvent;
use DB;

class FaceToFaceController extends Controller
{
    public function isAuthenticated($key) {
        $temporary_user = TemporaryUser::where('access_code', $key)
            ->where('valid_from', '<=', date('Y-m-d'))
            ->where('valid_until', '>=', date('Y-m-d'));

        return is_object($temporary_user->first());
    }

    protected function userDetails($key) {
        $user = TemporaryUser::where('access_code', $key)->selectRaw('id, email, name')->first();

        return $user;
    }

    protected function applicationDetails($project_id, $user_id) {
        $room = VirtualEventRoom::where('project_id', $project_id)->where('applicant_user_id', $user_id);

        return $room->first();
    }

    protected function getMajorSponsors($id) {
        $major = DB::table('virtual_events_view as v')
            ->leftJoin('virtual_event_details as d', 'v.id', '=', 'd.project_id')
            ->where('event_id', $id)
            ->select('v.id','v.company_id','v.company_name', 'v.logo', 'd.introduction', 'd.event_hall_media', 'd.media_type', 'd.media_file')
            ->where('package_type', 1)
            ->where('v.project_status', 2);

        return $major->get();
    } 
    protected function getMinorSponsors($id) {
        $minor = DB::table('virtual_events_view as v')
            ->leftJoin('virtual_event_details as d', 'v.id', '=', 'd.project_id')
            ->where('event_id', $id)
            ->select('v.id','v.company_id','v.company_name', 'v.logo', 'd.introduction', 'd.event_hall_media', 'd.media_type', 'd.media_file')
            ->where('package_type', 2)
            ->where('v.project_status', 2);

        return $minor->get();
    } 
    protected function getExhibitors($id) {
        $exhibitor = DB::table('virtual_events_view')->where('event_id', $id)
            ->select('id','company_id','company_name','company_profile', 'logo')
            ->where('package_type', 3)
            ->where('project_status', 2);

        return $exhibitor->get();
    } 
    protected function getApplications($id, $user_id) {
        $applications = DB::table('virtual_event_rooms as r')
            ->leftJoin('company_projects as p', 'p.id', '=', 'r.project_id')
            ->where('p.event_id', $id)
            ->where('r.applicant_user_id', $user_id)
            ->pluck('r.project_id');

        return $applications->toArray();
    } 

    public function authenticate(Request $request) {
        $temporary_user = TemporaryUser::where('access_code', $request->code);

        if(is_object($temporary_user->first())) {
            return response()->json([
                'message' => 'Authenticated'
            ], 200);
        }

        return response()->json([
            'message' => 'Access Denied'
        ], 401);
    }

    public function getUserDetails(Request $request) {
        $user = $this->userDetails($request->bearerToken());

        if(is_object($user)) {
            return response()->json($user);
        }

        return response()->json(['result' => 'Unauthorized'], 401);
    }


    public function getAttendees(Request $request, ApplicantService $applicantService) {
        if(!$this->isAuthenticated($request->bearerToken())) {
            return response()->json(['result' => 'Unauthorized'], 401);
        }

        $applicant_visits = DB::table('event_visitors as v')
            ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
            ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'v.virtual_event_id')
            ->orderBy('v.id', 'DESC')
            ->selectRaw('v.id, e.id as eid, u.id as user_id, a.firstname, a.lastname, u.email, u.contact_no, ad.municipality, ad.province, a.applying_for, e.event_id, e.event_title, v.went, v.date_attended, v.confirmed_by')
            ->where('u.email', $request->email);

        $applicant_details = $applicantService->getApplicantByEmail($request->email);

        return response()->json([
            'visits' => $applicant_visits->get(),
            'applicant' => $applicant_details
        ]);
    }

    public function confirmAttendance(Request $request, $id) {
        if(!$this->isAuthenticated($request->bearerToken())) {
            return response()->json(['result' => 'Unauthorized'], 401);
        }

        $visitor = EventVisitor::find($id);
        $visitor->went = 1;
        $visitor->confirmed_by = $this->userDetails($request->bearerToken())->name;
        $visitor->date_attended = date('Y-m-d');
        $visitor->save();

        return response()->json($visitor);
    }

    public function getParticipants(Request $request, $id, $user_id) {
        if(!$this->isAuthenticated($request->bearerToken())) {
            return response()->json(['result' => 'Unauthorized'], 401);
        }

        $major = $this->getMajorSponsors($id);
        $minor = $this->getMinorSponsors($id);
        $exhibitor = $this->getExhibitors($id);
        $applications = $this->getApplications($id, $user_id);

        return response()->json([
            'major' => $major,
            'minor' => $minor,
            'exhibitor' => $exhibitor,
            'applications' => $applications
        ]);
    }

    public function sendApplication(Request $request) {
        if(!$this->isAuthenticated($request->bearerToken())) {
            return response()->json(['result' => 'Unauthorized'], 401);
        }
        
        $existing_application = $this->applicationDetails($request->project_id, $request->user_id);
        if(is_object($existing_application)) {
            return response()->json($existing_application, 201);
        }

        $job_vacancy = JobVacancy::where('project_id', $request->project_id)->orderBy('id', 'ASC')->first();
        
        $virtual_room = new VirtualEventRoom();
        $virtual_room->project_id = $request->project_id;
        $virtual_room->applicant_user_id = $request->user_id;
        $virtual_room->job_vacancy_id = is_object($job_vacancy) ? $job_vacancy->id : null;
        $virtual_room->applicant_in = 1;
        $virtual_room->save();
        
        $major = $this->getMajorSponsors($request->event_id);
        $minor = $this->getMinorSponsors($request->event_id);
        $exhibitor = $this->getExhibitors($request->event_id);
        $applications = $this->getApplications($request->event_id, $request->user_id);

        return response()->json([
            'major' => $major,
            'minor' => $minor,
            'exhibitor' => $exhibitor,
            'applications' => $applications
        ]);
    }

    public function getAddresses() {
        $provinces = Province::orderBy('province_name', 'ASC');
        $cities = City::orderBy('city_name', 'ASC');

        return response()->json([
            'provinces' => $provinces->get(),
            'cities' => $cities->get()
        ]);
    }

    public function generatePassword($length = 7) {
        $input = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $input_length = strlen($input);
        $random_string = '';
        for($i = 0; $i < $length; $i++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return $random_string;
    }

    public function saveApplicant(Request $request, ApplicantService $applicantService) {
        $applicant = $applicantService->saveApplicant($request);

        $user = User::find($applicant->id);
        $mail_content = view('mail.applicant-activation', ['user' => $user])->render();
        $mail_controller = new MailController();
        $mail_controller->send($user->email, "Magnus Job Fair - Account Activation", $mail_content);

        return response()->json($applicant);
    }

    public function updateApplicant(Request $request, ApplicantService $applicantService) {
        $applicant = Applicant::where('user_id', $request->id)->first();

        if($request->applying_for) {
            $applicant = Applicant::find($applicant->id);
            $applicant->applying_for = $request->applying_for;
            $applicant->sex = $request->sex;
            $applicant->highest_educational_level = $request->highest_educational_level;
            $applicant->save();
        }

        if($request->activate_account) {
            $user = User::find($request->id);
            $user->password = bcrypt($request->password);
            $user->status = 'Active';
            $user->save();
        }

        $present_address = ApplicantPresentAddress::where('applicant_id', $applicant->id);
        if($present_address->first()) {
            $address = ApplicantPresentAddress::where('applicant_id', $applicant->id)->update([
                'barangay' => $request->barangay,
                'municipality' => $request->municipality,
                'province' => $request->province
            ]);
        }
        else {
            $address = new ApplicantPresentAddress();
            $address->applicant_id = $applicant->id;
            $address->barangay = $request->barangay;
            $address->municipality = $request->municipality;
            $address->province = $request->province;
            $address->save();
        }

        return response()->json($applicantService->getApplicantByUserId($request->id));
    }

    public function getEvents($id, VirtualEventService $virtualEventService) {
        $visited = EventVisitor::where('user_id', $id)->select('virtual_event_id');
        return response()->json([
            'visited_events' => $visited->get(),
            'events' => $virtualEventService->getMegaJobFairEvents('active')
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function saveEventVisits($id, Request $request, VirtualEventService $virtualEventService) {
        $visits = [];
        foreach($request->events as $e) {
            if($e) {
                $visits[] = $virtualEventService->saveUserVisit($id, $e);
            }
        }

        return response()->json($visits);
    }

    public function searchApplicantByEmail(Request $request, ApplicantService $applicantService) {
        return response()->json($applicantService->getApplicantByEmail($request->email));
    } 

    public function sendActivationEmail($id) {
        $user = User::find($id);
        $mail_content = view('mail.applicant-activation', ['user' => $user])->render();
        $mail_controller = new MailController();
        $mail_controller->send($user->email, "Magnus Job Fair - Account Activation", $mail_content);

        return response()->json($user);
    }

    public function exportFaceToFaceAttendees($id) {
        $event = VirtualEvent::find($id);
        $applicant_visits = DB::table('event_visitors as v')
            ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
            ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'v.virtual_event_id')
            ->orderBy('v.id', 'DESC')
            ->selectRaw('v.id, e.id as eid, u.id as user_id, a.firstname, a.lastname, a.sex, a.highest_educational_level, u.email, u.contact_no, ad.barangay, ad.municipality, ad.province, a.applying_for, e.event_id, e.event_title, v.went, v.date_attended, v.confirmed_by')
            ->where('v.went', 1)
            ->where('e.id', $id);

        $rows = [];

        $rows[] = [
            'Applicant Number', 
            'Event ID', 
            'Applicant', 
            'Contact Number', 
            'Email', 
            'Gender', 
            'Educational Attainment', 
            'Barangay', 
            'City', 
            'Provice',
            'Attended', 
            'Date Attended' 
        ];

        foreach($applicant_visits->get() as $visit) {
            $rows[] = [
                $visit->id,
                $visit->event_id,
                $visit->firstname . ' ' . $visit->lastname,
                $visit->contact_no,
                $visit->email,
                $visit->sex,
                $visit->highest_educational_level,
                $visit->barangay,
                $visit->municipality,
                $visit->province,
                $visit->applying_for,
                'Confirmed By : ' . $visit->confirmed_by,
                date('d-M-Y', strtotime($visit->date_attended))
            ];
        }

        // Set the headers for the CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'. $event->event_id .'.csv"');

        // Open a file handle in memory for writing
        $output = fopen('php://output', 'w');

        // Loop through the array and write each row to the CSV
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }

        // Close the file handle
        fclose($output);

        // Exit the script to prevent any further output
        exit();
    }

    public function exportFaceToFaceAttendeesNSRP($id) {
        $event = VirtualEvent::find($id);
        $latest_school = ApplicantEducation::select('applicant_id', DB::raw('MAX(id) as id'))->groupBy('applicant_id');
        $latest_experience = ApplicantExperience::select('applicant_id', DB::RAW('MAX(id) as id'))->groupBy('applicant_id');
        $latest_preferred_occupation = ApplicantOccupationIndustry::select('applicant_id', DB::RAW('MAX(id) as id'))->groupBy('applicant_id');
        $latest_training = ApplicantTraining::select('applicant_id', 'id', DB::RAW('MAX(end_date) as end_date'))->groupBy('applicant_id');
        $latest_eligibility = ApplicantEligibility::select('applicant_id', DB::RAW('MAX(id) as id'))->groupBy('applicant_id');
        $applicant_visits = DB::table('event_visitors as v')
            ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
            ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'v.virtual_event_id')
            ->leftJoinSub($latest_school, 'latest_educ', function ($join) {
                $join->on('a.id', '=', 'latest_educ.applicant_id');
            })
            ->leftJoinSub($latest_experience, 'latest_exp', function ($join) {
                $join->on('a.id', '=', 'latest_exp.applicant_id');
            })
            ->leftJoinSub($latest_preferred_occupation, 'latest_occu', function ($join) {
                $join->on('a.id', '=', 'latest_occu.applicant_id');
            })
            ->leftJoinSub($latest_training, 'latest_training', function ($join) {
                $join->on('a.id', '=', 'latest_training.applicant_id');
            })
            ->leftJoinSub($latest_eligibility, 'latest_eligibility', function ($join) {
                $join->on('a.id', '=', 'latest_eligibility.applicant_id');
            })
            ->leftJoin('applicant_educations as educ', 'educ.id', '=', 'latest_educ.id')
            ->leftJoin('applicant_experiences as exp', 'exp.id', '=', 'latest_exp.id')
            ->leftJoin('applicant_occupation_industries as occupation', 'occupation.id', '=', 'latest_occu.id')
            ->leftJoin('applicant_dialects as dialect', 'dialect.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_disabilities as disability', 'disability.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_trainings as training', 'training.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_eligibilities as eligibility', 'eligibility.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_century_skills as cskills', 'cskills.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_technical_skills as tskills', 'tskills.applicant_id', '=', 'a.id')
            ->orderBy('v.id', 'DESC')
            ->selectRaw('e.id as eid, 
                u.id as user_id, 
                a.*,
                dialect.*,
                disability.*,
                training.*,
                eligibility.*,
                cskills.*,
                tskills.*,
                exp.*,
                occupation.occupation,
                occupation.industry,
                u.email, 
                u.contact_no, 
                ad.house_no,
                ad.barangay, 
                ad.municipality, 
                ad.province, 
                a.applying_for, 
                e.event_id, 
                e.event_title, 
                v.went, 
                v.date_attended, 
                v.confirmed_by, 
                educ.school as school, 
                educ.year_graduated,
                educ.course,
                educ.awards,
                v.id')
            ->where('v.went', 1)
            ->where('e.id', $id)
            ->groupBy('u.id');
        
        $rows = [];

        $virtual_event_summary = VirtualEventService::eventParticipantResultSummary($id);
        $rows[] = [
            'Event ID', $event->event_id
        ];
        $rows[] = [
            '',
            'Registered',
            'Mismatched',
            'Failed',
            'Qualified',
            'HOTS',
            'Near Hire',
            'Hired',
            'Withdrawn'
        ];
        $rows[] = [
            'Male',
            $virtual_event_summary['registered']['male'],
            $virtual_event_summary['mismatched']['male'],
            $virtual_event_summary['not_qualified']['male'],
            $virtual_event_summary['qualified']['male'],
            $virtual_event_summary['hots']['male'],
            $virtual_event_summary['near_hire']['male'],
            $virtual_event_summary['placed']['male'],
            $virtual_event_summary['withdrawn']['male'],
        ];
        $rows[] = [
            'Female',
            $virtual_event_summary['registered']['female'],
            $virtual_event_summary['mismatched']['female'],
            $virtual_event_summary['not_qualified']['female'],
            $virtual_event_summary['qualified']['female'],
            $virtual_event_summary['hots']['female'],
            $virtual_event_summary['near_hire']['female'],
            $virtual_event_summary['placed']['female'],
            $virtual_event_summary['withdrawn']['female'],
        ];
        $rows[] = [
            'Not Specified',
            $virtual_event_summary['registered']['nogender'],
            $virtual_event_summary['mismatched']['nogender'],
            $virtual_event_summary['not_qualified']['nogender'],
            $virtual_event_summary['qualified']['nogender'],
            $virtual_event_summary['hots']['nogender'],
            $virtual_event_summary['near_hire']['nogender'],
            $virtual_event_summary['placed']['nogender'],
            $virtual_event_summary['withdrawn']['nogender'],
        ];

        $rows[] = [
            'Total',
            $virtual_event_summary['registered']['male'] + $virtual_event_summary['registered']['female'] + $virtual_event_summary['registered']['nogender'],
            $virtual_event_summary['mismatched']['male'] + $virtual_event_summary['mismatched']['female'] + $virtual_event_summary['mismatched']['nogender'],
            $virtual_event_summary['not_qualified']['male'] + $virtual_event_summary['not_qualified']['female'] + $virtual_event_summary['not_qualified']['nogender'],
            $virtual_event_summary['qualified']['male'] + $virtual_event_summary['qualified']['female'] + $virtual_event_summary['qualified']['nogender'],
            $virtual_event_summary['hots']['male'] + $virtual_event_summary['hots']['female'] + $virtual_event_summary['hots']['nogender'],
            $virtual_event_summary['near_hire']['male'] + $virtual_event_summary['near_hire']['female'] + $virtual_event_summary['near_hire']['nogender'],
            $virtual_event_summary['placed']['male'] + $virtual_event_summary['placed']['female'] + $virtual_event_summary['placed']['nogender'],
            $virtual_event_summary['withdrawn']['male'] + $virtual_event_summary['withdrawn']['female'] + $virtual_event_summary['withdrawn']['nogender'],
        ];

        $rows[] = [];
        $rows[] = [];
        $rows[] = [
            'Number',
            'Applicant Number', 
            'Event ID', 
            'First Name', 
            'Last Name', 
            'Suffix', 
            'Email', 
            'Date of Birth', 
            'Age', 
            'Sex', 
            'Place of Birth', 
            'Civil Status', 
            'Citizenship', 
            'Height', 
            'Weight', 
            'Primary Mobile Number', 
            'Landline Number',
            'House No', 
            'Barangay', 
            'City', 
            'Provice', 
            'Employment Status',
            'Actively Looking for Work',
            'Willing to Work Immediately',
            'Are you a 4Ps beneficiary?',
            'Are you an OFW?',
            'Preferred Occupation and Industry',
            'Salary Expectation',
            'Currently in School',
            'Highest Educational Attainment',
            'Year Graduated/Last Attended',
            'School', 
            'Course/Program', 
            'Awards and Honors Received', 
            'Currently in Training', 
            'Training', 
            'Duration of Course', 
            'Training Institution', 
            'Certificates', 
            'Completed', 
            'Career Service/Board/Bar', 
            'License Number', 
            'Expiry Date', 
            'Language Proficiency Certification', 
            'Dialects Spoken', 
            'Disability', 
            'Company Name', 
            'Address', 
            'Position Held', 
            'Inclusive Dates', 
            'Status of Appointment', 
            '21st CENTURY SKILLS ? Check five (5) skills you possess (self?assesment)', 
            'TECHNICAL SKILLS ACQUIRED WITHOUT FORMAL TRAINING'
        ];

        foreach($applicant_visits->get() as $idx => $visit) {
            $dialects = ApplicantService::getDialects($visit);
            $disabilities = ApplicantService::getDisabilities($visit);
            $languages = ApplicantService::getLanguages($visit);
            $century_skils = ApplicantService::getCenturySkills($visit);
            $tech_skils = ApplicantService::getTechnicalSkills($visit);
            
            $rows[] = [
                $idx + 1,
                $visit->id,
                $visit->event_id,
                $visit->firstname,
                $visit->lastname,
                $visit->suffix,
                $visit->email,
                $visit->birthdate,
                ApplicantService::calculateAge($visit->birthdate),
                $visit->sex,
                $visit->birthplace,
                $visit->civil_status,
                $visit->citizenship,
                $visit->height,
                $visit->weight,
                $visit->primary_mobile,
                $visit->landline,
                $visit->house_no,
                $visit->barangay,
                $visit->municipality,
                $visit->province,
                $visit->employment_status,
                $visit->looking_for_work !== null ? ($visit->looking_for_work ? 'Yes' : 'No') : '',
                $visit->work_immediately !== null ? ($visit->work_immediately ? 'Yes' : 'No') : '',
                $visit->beneficiary_4ps !== null ? ($visit->beneficiary_4ps ? 'Yes - ' . $visit->beneficiary_4ps_id : 'No') : '',
                $visit->is_ofw !== null ? ($visit->is_ofw ? 'Yes' : 'No') : '',
                $visit->occupation ? $visit->occupation . ($visit->industry ? "(". $visit->industry .")" : '')  : '',
                $visit->expected_salary,
                $visit->is_studying !== null ? ($visit->is_studying ? 'Yes' : 'No') : '',
                $visit->highest_educational_level,
                $visit->year_graduated,
                $visit->school,
                $visit->course,
                $visit->awards,
                $visit->currently_in_training !== null ? ($visit->currently_in_training ? 'Yes' : 'No') : '',
                $visit->training,
                $visit->institution,
                $visit->certificates,
                $visit->training ? ($visit->completed ? 'Yes' : 'No') : '',
                $visit->career,
                $visit->license_number,
                $visit->expiry_date,
                $languages,
                $dialects,
                $disabilities,
                $visit->company,
                $visit->address,
                $visit->position,
                $visit->start_date ? $visit->start_date . ' - ' . $visit->end_date : '',
                $visit->appointment_status,
                $century_skils,
                $tech_skils
            ];
        }

        // Set the headers for the CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'. $event->event_id .'-NSRP.csv"');

        // Open a file handle in memory for writing
        $output = fopen('php://output', 'w');

        // Loop through the array and write each row to the CSV
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }

        // Close the file handle
        fclose($output);

        // Exit the script to prevent any further output
        exit();
    }

    public function getApplicantResume($id, Request $request) {
        header('location:', 'https://magnusjobfair.com/applicant/resume/' . $id . '/' . $request->filename);
    }
}
