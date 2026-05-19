<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Applicant;
use App\JobApplicantView;
use DB;
use App\User;
use App\ApplicantCenturySkill;
use App\ApplicantDialect;
use App\ApplicantDisability;
use App\ApplicantEducation;
use App\ApplicantLanguage;
use App\ApplicantPresentAddress;
use App\ApplicantPermanentAddress;
use App\ApplicantTechnicalSkill;
use App\ApplicantEligibility;
use App\ApplicantTraining;
use App\ApplicantOccupationIndustry;
use App\ApplicantWorkLocation;
use App\ApplicantExperience;
use App\CmApplicantExperience;
use App\CmApplicantFaq;
use App\VirtualEventRoom;
use PDF;
use Auth;

use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class ApplicantController extends Controller
{
    public function index() {
        if(Auth::User()->account_type == 'school') {
            return view('school.applicants');
        }
        else {
            if(Auth::user()->account_type == 'handler') {
                return redirect('/projects/requests/list');
            }

            return view('applicants.index');
        }
    }

    public function getApplicants(Request $request) {
        if($request->status == 'Online') {
            $applicants = DB::table('virtual_event_room_applicants as r')
                ->join('users as u', 'u.id', '=', 'r.user_id')
                ->join('applicants as a', 'a.user_id', '=', 'u.id')
                ->leftJoin('users as cm', 'cm.id', '=', 'a.career_manager_id')
                ->join('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
                ->select('a.id','a.user_id','a.resume','a.call_center_exp', 'a.career_manager_id','cm.name as career_manager', 'a.firstname', 'a.lastname','a.handler_remarks','a.source', 'a.applying_for', 'a.created_at','u.email', 'u.status' ,'u.ip_address', 'u.contact_no', 'ad.municipality', 'r.last_online')
                ->where('r.last_online', '>=', date('Y-m-d H:i:s', time() - 60))
                ->groupBy('u.id');
        }
        else {
            $applicants = DB::table('applicants as a')
                ->join('users as u', 'u.id', '=', 'a.user_id')
                ->leftJoin('users as cm', 'cm.id', '=', 'a.career_manager_id')
                ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
                ->orderBy('a.created_at', 'DESC')
                ->select('a.id','a.user_id','a.resume','a.call_center_exp', 'a.career_manager_id', 'a.firstname', 'a.lastname','a.handler_remarks','a.source', 'a.applying_for', 'a.created_at','u.email', 'u.status' ,'u.ip_address', 'u.contact_no', 'ad.municipality');
            if($request->status) {
                $applicants->where('u.status', $request->status);
            }
            if($request->has('partial') && $request->partial == 1) {
                $page = $request->page;
                $offset = ($request->page * 1000) - 1000;

                $applicants->limit(1000);
            }

        }
        
        return response()->json($applicants->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function deleteApplicant($id) {
        $applicant = Applicant::find($id);
        $user = User::find($applicant->user_id);
        $applicantCenturySkill = ApplicantCenturySkill::where('applicant_id', $id)->delete();
        $applicantDialect = ApplicantDialect::where('applicant_id', $id)->delete();
        $applicantDisability = ApplicantDisability::where('applicant_id', $id)->delete();
        $applicantEducation = ApplicantEducation::where('applicant_id', $id)->delete();
        $applicantLanguage = ApplicantLanguage::where('applicant_id', $id)->delete();
        $applicantPresentAddress = ApplicantPresentAddress::where('applicant_id', $id)->delete();
        $applicantPermanentAddress = ApplicantPermanentAddress::where('applicant_id', $id)->delete();
        $applicantTechnicalSkill = ApplicantTechnicalSkill::where('applicant_id', $id)->delete();
        $applicantEligibility = ApplicantEligibility::where('applicant_id', $id)->delete();
        $applicantTraining = ApplicantTraining::where('applicant_id', $id)->delete();
        $applicantOccupationIndustry = ApplicantOccupationIndustry::where('applicant_id', $id)->delete();
        $applicantWorkLocation = ApplicantWorkLocation::where('applicant_id', $id)->delete();
        $applicantExperience = ApplicantExperience::where('applicant_id', $id)->delete();
        $applicant->delete();
        $user->delete();

        $virtualApplications = VirtualEventRoom::where('applicant_user_id', $user->id)->delete();

        return response([
            'status' => 'success'
        ]);
    }

    public function saveApplicantRemarks($id, Request $request) {
        $params = json_decode($request->getContent());
        $applicant = Applicant::find($id);
        $applicant->handler_remarks = $params->handler_remarks;
        $applicant->save();

        $applicant_details = DB::table('applicants as a')
                ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
                ->leftJoin('users as cm', 'cm.id', '=', 'a.career_manager_id')
                ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
                ->orderBy('a.created_at', 'DESC')
                ->where('a.id', $applicant->id)
                ->select('a.id','a.user_id', 'a.career_manager_id','cm.name as career_manager', 'a.firstname', 'a.lastname','a.handler_remarks','a.source', 'a.applying_for', 'a.created_at','u.email', 'u.status' ,'u.ip_address', 'u.contact_no', 'ad.municipality');
        return response()->json($applicant_details->first());
    }

    public function saveApplicant(Request $request) {
        $check = User::where('email', $request->email)->first();
        if(is_object($check)) {
            return response()->json([
                'message' => $request->email . ' already exists!'
            ], 403);
        }

        if($request->id) {
            $user = User::find($request->user_id);
            $applicant = Applicant::find($request->id);
        }
        else {
            $user = new User();
            $applicant = new Applicant();
        }

        $user->name = $request->firstname . ' ' . $request->lastname;
        $user->email = $request->email;
        $user->password = '-';
        $user->contact_no = $request->contact_no;
        $user->account_type = 'applicant';
        $user->status = 'Not-Active';
        $user->activation_token = md5($request->email . ':' . date('YmdHis'));
        $user->save();

        $applicant->firstname = $request->firstname;
        $applicant->lastname = $request->lastname;
        $applicant->user_id = $user->id;
        $applicant->birthdate = date('Y-m-d', strtotime($request->birthdate));
        $applicant->source = $request->source;
        $applicant->handler_remarks = $request->handler_remarks;
        $applicant->highest_educational_level = $request->highest_educational_level;
        $applicant->save();

        $checkAddress = ApplicantPresentAddress::where('applicant_id', $applicant->id)->first();
        if(is_object($checkAddress)) {
            $address = ApplicantPresentAddress::find($checkAddress->id);
        }
        else {
            $address = new ApplicantPresentAddress();
        }
        $address->applicant_id = $applicant->id;
        $address->house_no = $request->house_no;
        $address->barangay = $request->barangay;
        $address->municipality = $request->municipality;
        $address->province = $request->province;
        $address->save();

        $response = DB::table('applicants as a')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->orderBy('a.created_at', 'DESC')
            ->select('a.*', 'u.email', 'u.ip_address', 'u.contact_no', 'ad.municipality')
            ->where('a.id', $applicant->id)->first();
        
        $mail_content = view('mail.applicant-activation', ['user' => $user])->render();
        $mail_controller = new MailController();
        $mail_controller->send($user->email, "Magnus Job Fair - Account Activation", $mail_content);
        
        return response()->json($response);
    }

    public function sendActivationLink($id) {
        $user = User::find($id);
        if(!$user->activation_token) {
            $user->activation_token = md5($user->email . ':' . date('YmdHis'));
            $user->save();
        }

        $mail_content = view('mail.applicant-activation', ['user' => $user])->render();
        $mail_controller = new MailController();
        $mail_controller->send($user->email, "Magnus Job Fair - Account Activation", $mail_content);
        
        return response()->json([
            'status' => 'success',
            'link' => 'https://magnusjobfair.com/account/activate/' . $user->activation_token
        ]);
    }

    public function uploadApplicants(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = date('Ymd-His') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads/excel/faq/import'), $filename);

            $spreadsheet = IOFactory::load(public_path('/uploads/excel/faq/import/' . $filename));
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            foreach($rows as $idx => $r) {
                if($idx > 0) {
                    if(Auth::user()->account_type == 'career-manager') {
                        $user = User::where('email', trim($r[6]))->first();
                        if(is_object($user)) {
                            continue;
                        }
                        DB::transaction(function() use($r)
                        {
                            $cm = User::where('email', $r[0])->first();
                            $user = new User();
                            $user->email = $r[6];
                            $user->name = $r[1] . ' ' . $r[2];
                            $user->contact_no = $r[4];
                            $user->account_type = 'applicant';
                            $user->status = 'Not-Active';
                            $user->save();

                            $applicant = new Applicant();
                            $applicant->user_id = $user->id;
                            $applicant->career_manager_id = is_object($cm) ? $cm->id : null;
                            $applicant->firstname = $r[1];
                            $applicant->lastname = $r[2];
                            $applicant->birthdate = date('Y-m-d', strtotime($r[11]));
                            $applicant->employment_status = $r[13];
                            $applicant->sex = strtolower($r[12]) == 'm' ? 'Male' : 'Female';
                            $applicant->primary_mobile = $r[4];
                            $applicant->secondary_mobile = $r[5];
                            $applicant->highest_educational_level = $r[14];
                            $applicant->call_center_exp = strtolower($r[23]) == 'yes' ? 1 : 0; 
                            $applicant->willing_bpo = strtolower($r[24]) == 'yes' ? 1 : 0; 
                            $applicant->source = $r[32];
                            $applicant->save();

                            $address = new ApplicantPresentAddress();
                            $address->applicant_id = $applicant->id;
                            $address->house_no = $r[8];
                            $address->municipality = $r[10];
                            $address->save();

                            $faq = new CmApplicantFaq();
                            $faq->applicant_id = $applicant->id;
                            $faq->primary_email = $r[6];
                            $faq->secondary_email = $r[7];
                            $faq->primary_mobile = $r[4];
                            $faq->secondary_mobile = $r[5];
                            $faq->employment_status = $r[13];
                            $faq->home_address = $r[8];
                            $faq->zip_code = $r[9];
                            $faq->city = $r[10];
                            $faq->school = $r[15];
                            $faq->course = $r[16];
                            $faq->sy_start = isset(explode('-', $r[17])[0]) ? explode('-', $r[17])[0] : null;
                            $faq->sy_end = isset(explode('-', $r[17])[1]) ? explode('-', $r[17])[1] : null;
                            $faq->diploma = $r[18];
                            $faq->educational_attainment = $r[14];
                            $faq->expected_salary = $r[21];
                            $faq->expected_salary_negotiable = strtolower($r[22]) == 'yes' ? 1 : 0;
                            $faq->can_work_onsite = strtolower($r[25]) == 'yes' ? 1 : 0;
                            $faq->employment_availability = $r[28];
                            $faq->preferred_shift = $r[27];
                            $faq->travel = strtolower($r[29]) == 'yes' ? 1 : 0;
                            $faq->field_work = strtolower($r[30]) == 'yes' ? 1 : 0;
                            $faq->relocate = strtolower($r[31]) == 'yes' ? 1 : 0;
                            $faq->work_from_home = strtolower($r[26]) == 'yes' ? 1 : 0;
                            $faq->cm_remarks = $r[32];
                            $faq->save();

                            //CmApplicantExperience
                            $experiences = explode(';', $r[19]);
                            foreach($experiences as $ex) {
                                $details = explode(':', $ex);
                                $dates = explode('-', $details[3]);
                                $start_date = explode('/', $dates[0]);
                                $start_date = $start_date[1] . '-' . $start_date[0] . '-01';
                                $end_date = explode('/', $dates[1]);
                                $end_date = $end_date[1] . '-' . $end_date[0] . '-01';

                                $experience = new CmApplicantExperience();
                                $experience->applicant_id = $applicant->id;
                                $experience->industry = $details[0];
                                $experience->company = $details[1];
                                $experience->position = $details[2];
                                $experience->start_date = $start_date;
                                $experience->end_date = $end_date;
                                $experience->salary = $details[4];
                                $experience->save();
                                
                            }
                        });
                    }
                    else {
                        $user = User::where('email', trim($r[3]))->first();
                        if(is_object($user)) {
                            continue;
                        }
                        if(!(trim($r[0]) && trim($r[1]))) {
                            continue;
                        }
                        $user = new User();
                        $user->email = $r[3];
                        $user->name = $r[0] . ' ' . $r[1];
                        $user->contact_no = $r[4];
                        $user->account_type = 'applicant';
                        $user->status = 'Not-Active';
                        $user->save();

                        $applicant = new Applicant();
                        $applicant->user_id = $user->id;
                        $applicant->firstname = $r[0];
                        $applicant->lastname = $r[1];
                        $applicant->birthdate = date('Y-m-d', strtotime($r[2]));
                        // $applicant->house_no = $r[5];
                        // $applicant->barangay = $r[6];
                        // $applicant->municipality = $r[7];
                        // $applicant->province = $r[8];
                        $applicant->source = $r[9];
                        $applicant->highest_educational_level = $r[11];
                        $applicant->handler_remarks = $r[10];
                        $applicant->save();

                        $address = new ApplicantPresentAddress();
                        $address->applicant_id = $applicant->id;
                        $address->house_no = $r[5];
                        $address->barangay = $r[6];
                        $address->municipality = $r[7];
                        $address->province = $r[8];
                        $address->save();
                    }
                }
            }
        }
        if(Auth::user()->account_type == 'career-manager') {
            return redirect('/cm/applicants');
        }
        
        return redirect('/applicants');
    }

    public function downloadCSV(Request $request) {
        $applicants = DB::table('applicants as a')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->orderBy('a.created_at', 'DESC')
            ->select('a.*', 'u.email', 'u.contact_no', 'ad.municipality', 'u.status');

        if($request->start && $request->end) {
            $start = date('Y-m-d 00:00:00', strtotime($request->start));
            $end = date('Y-m-d 23:59:59', strtotime($request->end));
            $applicants->whereBetween('a.created_at', [$start, $end]);
        }
        
        if($request->status) {
            $applicants->where('u.status', $request->status);
        }

        header('Content-Encoding: UTF-8');
        header('Content-type: application/csv;charset=UTF-8');
        header('Content-Disposition: attachment; filename=applicants-1.csv');

        $fp = fopen('php://output', 'w');
        fputs( $fp, "\xEF\xBB\xBF" ); // UTF-8 BOM !!!!!
        $headers = ['Email','Full Name', 'First Name', 'Last Name','Contact Number', 'City', 'Sex', 'Registration Date', 'Source', 'Applying For','Status'];
        fputcsv($fp, $headers);
        foreach ($applicants->get() as $app) {
            $applicant = [
                $app->email,
                $app->firstname . ' ' . $app->lastname,
                $app->firstname, 
                $app->lastname, 
                $app->contact_no,
                $app->municipality,
                $app->sex,
                date('M d, Y h:i A', strtotime($app->created_at)),
                $app->source,
                $app->applying_for,
                $app->status
            ];
            fputcsv($fp, $applicant);
        }

    }

    public function backFill() {
        $applicants = DB::table('applicants as a')
            ->leftJoin('users as u', 'a.user_id', '=', 'u.id')
            ->select('u.id as user_id', 'a.primary_mobile', 'u.contact_no')
            ->whereNull('u.contact_no')
            ->whereNotNull('a.primary_mobile');
        
        $users = [];
        foreach($applicants->get() as $a) {
            $user = User::find($a->user_id);
            $user->contact_no = $a->primary_mobile;
            $user->save();

            $users[] = $user;
        }

        return response()->json($users);
    }

    public function viewFAQPdf($id) {
        $applicant = DB::table('applicants as a')
            ->join('cm_applicant_faqs as f', 'a.id', '=', 'f.applicant_id')
            ->where('a.id', $id)
            ->selectRaw('a.firstname, a.lastname, a.birthdate, f.*')
            ->first();

        $experiences = CmApplicantExperience::where('applicant_id', $id);
        $questions = DB::table('cm_applicant_additional_faqs as a')
            ->leftJoin('cm_additional_faqs as q', 'q.id', '=', 'a.cm_additional_faq_id')
            ->selectRaw('q.*, a.id as answer_id, a.answer')
            ->where('a.applicant_id', $id);
        $pdf = PDF::loadView('applicants.faq.pdf', [
                'applicant' => $applicant, 
                'experiences' => $experiences->get(),
                'questions' => $questions->get()
            ])
            ->setOptions(['isRemoteEnabled' => true, 'dpi' => 100])
            ->setPaper('a4', 'portrait');
        
        return $pdf->stream($applicant->firstname . '-' . $applicant->lastname . '-faq' . '.pdf');
    }

    public function applicantFaqList() {
        return view('applicants.faq.index');
    }

    public function getApplicantFaqList() {
        $faqs = DB::table('cm_applicant_faqs as f')
            ->leftJoin('applicants as a', 'f.applicant_id', '=', 'a.id')
            ->leftJoin('applicant_experience_view as v', 'a.id', '=', 'v.applicant_id')
            ->select('f.*', 'a.firstname', 'a.lastname', 'a.birthdate', 'v.experience');
        
        return $faqs->get();
    }

    public function deleteDuplicateEntries() {
		$users = DB::select('SELECT * FROM (SELECT email, count(id) as registrations FROM `users` group by email) as users WHERE registrations > 1');
        foreach($users as $eidx => $u) {
			$duplicate_users = User::where('email', $u->email)->orderBy('id', 'DESC');
            $duplicate_users_count = $duplicate_users->count();
			foreach($duplicate_users->get() as $idx => $d) {
				$duplicate_applicant = Applicant::where('user_id', $d->id)->first();
				$has_application = VirtualEventRoom::where('applicant_user_id', $d->id)->count();
                $has_faq = CmApplicantFaq::where('applicant_id', $duplicate_applicant->id)->count();

                if($has_application == 0 && $has_faq == 0) {
                    if($idx + 1 == $duplicate_users_count) {
                        continue;
                    }

                    $udelete = User::find($d->id);
                    $adelete = Applicant::find($duplicate_applicant->id);

                    $udelete->delete();
                    $adelete->delete();

                    echo $d->email . ' ' . $has_application . " " . $has_faq;
                }
			}
		}
	}
}
