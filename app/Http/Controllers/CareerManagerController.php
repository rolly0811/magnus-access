<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\VirtualEventRoom;
use App\User;
use App\ApplicantPresentAddress;
use App\Applicant;
use App\CmApplicantFaq;
use App\CmApplicantExperience;
use App\CmApplicantTransaction;
use App\CmAdditionalFaq;
use App\CmApplicantAdditionalFaq;
use App\CmApplicantFaqCompany;
use App\ApplicantExperience;
use DB;
use App\Http\Controllers\MailController;
use Auth;

class CareerManagerController extends Controller
{
    public function __construct() {
        $this->middleware(function ($request, $next) {
            if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'career-manager') {
                return $next($request);
            }
            else {
                return redirect('/login');
            }
        });
    }

    public function applicantStatus() {
        return view('virtual-events.career-manager.ve-applicant.index');
    }

    public function deleteVEApplication($id) {
        $room = VirtualEventRoom::find($id);
        $room->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function getApplicantStatus() {
        $applicants = DB::table('virtual_event_rooms as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('applicants as a', 'u.id', 'a.user_id')
            ->leftJoin('company_projects as p', 'p.id', '=', 'r.project_id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('job_vacancies as v', 'v.id', '=', 'r.job_vacancy_id')
            ->leftJoin('virtual_events as ve', 've.id', '=', 'p.event_id')
            ->where('r.applicant_in', 1)
            ->selectRaw('r.*,a.id as applicant_id, u.name, u.email, u.contact_no, v.job_title, c.company_name, ve.event_id, ve.event_title');

        return response()->json($applicants->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function applicants() {
        return view('applicants.index');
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

    public function FAQForm() {
        return view('career-manager.applicant.faq');
    }

    public function getFAQDetails($id) {
        $applicant = DB::table('applicants as a')
            ->leftJoin('cm_applicant_faqs as f', 'a.id', '=', 'f.applicant_id')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->selectRaw('f.*, u.id as user_id, u.email, u.contact_no, a.lastname, a.firstname, a.birthdate')
            ->where('a.id', $id);
        
        $experiences = CmApplicantExperience::where('applicant_id', $id);
        $transactions = CmApplicantTransaction::where('applicant_id', $id);
        $questions = DB::table('cm_additional_faqs as q')
            ->leftJoin('cm_applicant_additional_faqs as a', function  ($join) use ($id) {
                $join->on('q.id', '=', 'a.cm_additional_faq_id')
                ->where('a.applicant_id', $id);
            })
            ->selectRaw('q.*, a.id as answer_id, a.answer');
        $applications = DB::table('virtual_event_rooms as r')
            ->leftJoin('job_vacancies as v', 'v.id', '=', 'r.job_vacancy_id')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('users as cm', 'cm.id', '=', 'r.career_manager_id')
            ->leftJoin('company_projects as p', 'p.id', '=', 'r.project_id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->selectRaw('r.*, u.name, u.email, u.contact_no, c.company_name, v.job_title, e.event_id as event_id_str, cm.name as career_manager')
            ->where('r.applicant_user_id', $applicant->first()->user_id)
            ->where('r.applicant_in', 1);
        
        return response()->json([
            'applicant' => $applicant->first(),
            'experiences' => $experiences->get(),
            'transactions' => $transactions->get(),
            'questions' => $questions->get(),
            'applications' => $applications->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function saveFAQDetails($id, Request $request) {

        DB::beginTransaction();
        try {
            
            $fac_obj = CmApplicantFaq::where('applicant_id', $id)->first();
            $newly_created = false;
            if(is_object($fac_obj)) {
                $faq = CmApplicantFaq::find($fac_obj->id);
            }
            else {
                $newly_created = true;
                $faq = new CmApplicantFaq();
                $faq->applicant_id = $id;
            }

            $applicant = Applicant::find($id);
            $applicant->birthdate = date('Y-m-d', strtotime($request->birthdate));
            $applicant->career_manager_id = Auth::user()->id;
            $applicant->faq_created_at = !$applicant->faq_created_at ? date('Y-m-d H:i:s') : $applicant->faq_created_at;
            $applicant->save();

            $faq->primary_email = $request->email;
            $faq->secondary_email = $request->secondary_email;
            $faq->primary_mobile = $request->contact_no;
            $faq->secondary_mobile = $request->secondary_mobile;
            $faq->employment_status = $request->employment_status;
            $faq->home_address = $request->home_address;
            $faq->zip_code = $request->zip_code;
            $faq->city = $request->city;
            $faq->school = $request->school;
            $faq->course = $request->course;
            $faq->sy_start = $request->sy_start;
            $faq->sy_end = $request->sy_end;
            $faq->diploma = $request->diploma;
            $faq->govt_ids = $request->govt_ids;
            $faq->educational_attainment = $request->educational_attainment;
            $faq->expected_salary = str_replace([',', ' '], '', $request->expected_salary);
            $faq->expected_salary_negotiable = $request->expected_salary_negotiable;
            $faq->can_work_onsite = $request->can_work_onsite;
            $faq->employment_availability = $request->employment_availability;
            $faq->preferred_shift = $request->preferred_shift;
            $faq->travel = $request->travel;
            $faq->field_work = $request->field_work;
            $faq->relocate = $request->relocate;
            $faq->will_work_onsite = $request->will_work_onsite;
            $faq->work_from_home = $request->work_from_home;
            $faq->prev_employee = $request->prev_employee;
            $faq->prev_employee_date = $request->prev_employee_date ? date('Y-m-d', strtotime($request->prev_employee_date)) : null;
            $faq->prev_employee_position = $request->prev_employee_position;
            $faq->prev_application = $request->prev_application;
            $faq->prev_application_date = $request->prev_application_date ? date('Y-m-d', strtotime($request->prev_application_date)) : null;
            $faq->cm_remarks = $request->cm_remarks;
            $faq->save();

            $del_exp = [];
            foreach($request->experiences as $exp) {
                
                if(isset($exp['id']) && $exp['id']) {
                    $experience = CmApplicantExperience::find($exp['id']);
                }
                else {
                    $app_experience = new ApplicantExperience();
                    $app_experience->applicant_id = $id;
                    $app_experience->company = $exp['company'];
                    $app_experience->address = $exp['site'];
                    $app_experience->position = $exp['position'];
                    $app_experience->start_date = date('m/Y', strtotime($exp['start_date'] . ' +1 day'));
                    $app_experience->end_date = $exp['end_date'] ? date('m/Y', strtotime($exp['end_date'] . ' +1 day')) : null;
                    $app_experience->save();

                    $experience = new CmApplicantExperience();
                }
                
                $experience->applicant_id = $id;
                $experience->industry = $exp['industry'];
                $experience->company = $exp['company'];
                $experience->site = $exp['site'];
                $experience->position = $exp['position'];
                $experience->start_date = $exp['start_date'] ? date('Y-m-d', strtotime($exp['start_date'])) : null;
                $experience->end_date = $exp['end_date'] ? date('Y-m-d', strtotime($exp['end_date'])) : null;
                $experience->salary = str_replace([',', ' '], '', $exp['salary']);
                $experience->save();

                $del_exp[] = $experience->id;
            }
            $experiences = CmApplicantExperience::whereNotIn('id', $del_exp)
                ->where('applicant_id', $id)
                ->delete();

            foreach($request->questions as $q) {
                if($q['answer_id']) {
                    $question = CmApplicantAdditionalFaq::where('cm_additional_faq_id', $q['id'])
                        ->where('applicant_id', $id)
                        ->update(['answer' => trim($q['answer'])]);
                }
                else {
                    $checkQuestion = CmApplicantAdditionalFaq::where('cm_additional_faq_id', $q['id'])
                        ->where('applicant_id', $id)->first();
                    if(is_object($checkQuestion)) {
                        $question = CmApplicantAdditionalFaq::find($checkQuestion->id);
                    }
                    else {
                        $question = new CmApplicantAdditionalFaq();
                        $question->applicant_id = $id;
                        $question->cm_additional_faq_id = $q['id'];
                    }

                    $question->answer = trim($q['answer']);
                    $question->save();
                }
            }

            DB::commit();

            return response()->json($faq);
        } catch (\Exception $e) {

            DB::rollback();

            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveCMTransaction($id, Request $request) {
        if($request->id) {
            $transaction = CmApplicantTransaction::find($request->id);
        }
        else {
            $transaction = new CmApplicantTransaction();
            $transaction->applicant_id = $id;
        }

        $transaction->career_manager = Auth::user()->name;
        $transaction->with_cc = $request->with_cc;
        $transaction->call_status = $request->call_status;
        $transaction->remarks = $request->remarks;
        $transaction->cm_progress = $request->cm_progress;
        $transaction->other_industry = $request->other_industry;
        $transaction->save();

        return response()->json($transaction);

    }

    public function deleteCMTransaction($id, $tid) {
        $transaction = CmApplicantTransaction::find($tid);
        $transaction->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }


    public function additionalQuestions() {
        return view('career-manager.additional-question.index');
    }

    public function getAdditionalQuestions() {
        $questions = CmAdditionalFaq::orderBy('id', 'ASC');
        return response()->json($questions->get());
    }

    public function saveAdditionalQuestion(Request $request){
        if($request->id) {
            $question = CmAdditionalFaq::find($request->id);
        }
        else {
            $question = new CmAdditionalFaq();
        }

        $question->question = $request->question;
        $question->answer_type = $request->answer_type;
        $question->answer_options = str_replace(', ', ',', $request->answer_options);
        $question->save();

        return response()->json($question);
    }

    public function deleteAdditionalQuestion($id){
        //cm_applicant_additional_faqs
        $checkIfQuestioned = CmApplicantAdditionalFaq::where('cm_additional_faq_id', $id);
        if(is_object($checkIfQuestioned->first())) {
            return response()->json([
                'status' => 'success',
                'message' => 'This question cannot be deleted because it has been used for some interviews. '
            ], 403);
        }
        else {
            $question = CmAdditionalFaq::find($id);
            $question->delete();

            return response()->json([
                'status' => 'success'
            ]);
        }
    }

    public function companyList($id) {
        $companies = DB::table('companies as c')
            ->leftJoin('cm_applicant_faq_companies as fc', function ($join) use ($id) {
                $join->on('c.id', '=', 'fc.company_id')->where('fc.applicant_id', $id);
            })
            ->selectRaw('c.id, c.company_name, fc.id as share_id');

        return response()->json($companies->get());
    }

    public function unShare($id, $sid) {
        $faq_company = CmApplicantFaqCompany::find($sid);
        $faq_company->delete();

        return response()->json(['status' => 'success']);
    }

    public function submitApplication(Request $request) {
        if($request->id) {
            $room = VirtualEventRoom::find($request->id);
            $room->project_id = $request->project_id;
            $room->applicant_user_id = $request->user_id;
            $room->career_manager_id = Auth::user()->id;
            $room->job_vacancy_id = $request->job_vacancy_id;
            $room->career_manager_remarks = $request->career_manager_remarks;
            $room->cm_endorsement = $request->cm_endorsement;
            $room->applicant_in = 1;
            $room->save();
        }
        else {
            $existing_application = VirtualEventRoom::where('project_id', $request->project_id)
                ->where('applicant_user_id', $request->user_id)
                ->where('job_vacancy_id', $request->job_vacancy_id)
                ->first();
            
            if(is_object($existing_application)) {
                $room = $existing_application;
            }
            else {
                $room = new VirtualEventRoom();
            }
            
            $room->project_id = $request->project_id;
            $room->applicant_user_id = $request->user_id;
            $room->career_manager_id = Auth::user()->id;
            $room->job_vacancy_id = $request->job_vacancy_id;
            $room->career_manager_remarks = $request->career_manager_remarks;
            $room->cm_endorsement = $request->cm_endorsement;
            $room->applicant_in = 1;
            $room->save();
        }

        

        $applications = DB::table('virtual_event_rooms as r')
            ->leftJoin('job_vacancies as v', 'v.id', '=', 'r.job_vacancy_id')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('users as cm', 'cm.id', '=', 'r.career_manager_id')
            ->leftJoin('company_projects as p', 'p.id', '=', 'r.project_id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->selectRaw('r.*, u.name, u.email, u.contact_no, c.company_name, v.job_title, e.event_id as event_id_str, cm.name as career_manager')
            ->where('r.id', $room->id);

        return response()->json($applications->first());


        // $room->applicant_user_id
    }

}
