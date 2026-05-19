<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CompanyProjectInfo;
use App\CompanyProject;
use App\Company;
use App\JobVacancy;
use App\JobVacancyApplication;
use DB;
use Auth;

class FeaturedController extends Controller
{
    public function index() {
        return view('featured.index');
    }

    public function featuredCompanyDetails($id) {
        return view('featured.details');
    }

    public function getFeaturedCompanies(Request $request) {
        $featured = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->select('p.*', 
                'c.company_name',
                'i.subscription_start', 
                'i.subscription_end', 
                'i.subscription_start', 
                'i.allowed_titles', 
                'i.additional_title', 
                'subscription_duration',
                DB::raw('(SELECT COUNT(id) from job_vacancies WHERE project_id=p.id) as job_vacancy_count'),
                DB::raw('(SELECT COUNT(id) from job_vacancy_applications WHERE project_id=p.id) as application_count'),
                DB::raw('(SELECT GROUP_CONCAT(job_title) from job_vacancies WHERE project_id=p.id) as job_title'),
                DB::raw('(SELECT GROUP_CONCAT(job_description) from job_vacancies WHERE project_id=p.id) as job_description'),
                DB::raw('(SELECT GROUP_CONCAT(qualifications) from job_vacancies WHERE project_id=p.id) as qualifications'))
            ->where('p.category_id', 8);
        
        if($request->status == 'active') {
            $featured->where('i.subscription_end', '>=', date('Y-m-d'));
        }
        elseif($request->status == 'expired') {
            $featured->where('i.subscription_end', '<', date('Y-m-d'));
        }

        return response()->json($featured->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function getFeaturedCompanyDetails($id) {
        $featured = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->select('p.*', 
                'c.id as company_id',
                'c.company_name',
                'c.logo',
                'c.office_address',
                'c.company_profile',
                'i.subscription_start', 
                'i.subscription_end', 
                'i.subscription_start', 
                'i.allowed_titles', 
                'i.additional_title', 
                'subscription_duration')
            ->where('p.id', $id)
            ->first();
        
        // $job_vacancies = JobVacancy::where('project_id', $id)
        //     ->orderBy('job_title', 'asc');

        $job_vacancies = DB::table('job_vacancies as v')
            ->leftJoin('job_vacancy_applications as a', 'a.vacancy_id', '=', 'v.id')
            ->select('v.*', DB::raw('COUNT(a.id) as applications'))
            ->where('v.project_id', $id)
            ->groupBy('v.id')
            ->orderBy('job_title', 'ASC');

        return response()->json([
            'details' => $featured,
            'job_vacancies' => $job_vacancies->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function addJobVacancy($id, Request $request) {

        $featured = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->select(
                'i.subscription_start', 
                'i.subscription_end', 
                'i.subscription_start', 
                'i.allowed_titles', 
                'i.additional_title')
            ->where('p.id', $id)
            ->first();
        
        if(date('Y-m-d') <= $featured->subscription_end) {
            $vacancies = JobVacancy::where('project_id', $id);
            if($vacancies->count() < ($featured->allowed_titles + $featured->additional_title)) {
                $vacancy = new JobVacancy();
                $vacancy->project_id = $id;
                $vacancy->job_title = $request->job_title;
                $vacancy->job_description = $request->job_description;
                $vacancy->qualifications = $request->qualifications;
                $vacancy->compensation = $request->compensation;
                $vacancy->status = $request->status ? $request->status : 0;
                $vacancy->job_vacancies = $request->job_vacancies;
                $vacancy->save();

                return response()->json($vacancy, 200, [], JSON_NUMERIC_CHECK);
            }
            else {
                return response()->json(['message' => 'Limit has been reached'], 403, [], JSON_NUMERIC_CHECK);
            }
        }
        else {
            return response()->json(['message' => 'Subscription is already expired.'], 403, [], JSON_NUMERIC_CHECK);
        }
        
    }

    public function updateJobVacancy($id, Request $request) {
        $featured = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->select(
                'i.subscription_start', 
                'i.subscription_end', 
                'i.subscription_start', 
                'i.allowed_titles', 
                'i.additional_title')
            ->where('p.id', $id)
            ->first();
        
        if($featured->subscription_end) {
            $vacancy = JobVacancy::find($request->id);
            $vacancy->job_title = $request->job_title;
            $vacancy->job_description = $request->job_description;
            $vacancy->qualifications = $request->qualifications;
            $vacancy->compensation = $request->compensation;
            $vacancy->status = $request->status;
            $vacancy->job_vacancies = $request->job_vacancies;
            $vacancy->save();

            return response()->json($vacancy, 200, [], JSON_NUMERIC_CHECK);
        }
        else {
            return response()->json(['message' => 'Subscription is already expired.'], 403, [], JSON_NUMERIC_CHECK);
        }
    }

    public function deleteJobVacancy($id, $vid) {
        $vacancy = JobVacancy::find($vid);
        if(is_object($vacancy)) {
            $vacancy->delete();
        }

        return response()->json(['status' => 'success']);
    }

    public function getApplicants($vacancy_id) {
        $applicants = DB::table('job_vacancy_applications as v')
            ->leftJoin('applicants as a', 'v.applicant_id', '=', 'a.id')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->select('a.*', 'v.id as application_id', 'u.email', 'u.contact_no')
            ->where('v.vacancy_id', $vacancy_id);
        
        return response()->json($applicants->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function saveApplicantRemarks($id, Request $request) {
        $params = json_decode($request->getContent());
        $application = JobVacancyApplication::find($id);
        $application->remarks = $params->remarks;
        $application->save();

        return response()->json($application);
    }
}
