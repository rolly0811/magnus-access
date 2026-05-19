<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CompanyProject;
use App\CompanyProjectInfo;
use App\Company;
use App\JobVacancy;
use App\FeaturedCompanyApplicant;
use DB;
use Auth;
use App\User;
use App\Applicant;
use App\FeaturedCompanyDetailsView;

class ClientFeaturedController extends Controller
{
    public function companyInfo() {
        return view('client.featured.company-info');
    }

    public function getFeaturedProjects() {
        $company_details = Company::find(Auth::user()->company_id);
        $featured = FeaturedCompanyDetailsView::where('subscription_end', '>=', date('Y-m-d'))
            ->where('company_id',  Auth::user()->company_id);
        $projects = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'p.id', '=', 'i.project_id')
            ->select('p.*', 'i.subscription_start', 'i.subscription_end','i.generated_code' )
            ->where('i.subscription_end', '>=', date('Y-m-d'))
            ->where('p.company_id', Auth::user()->company_id);
        
        return response()->json(
            [
                'featured_vacancies' => $featured->get(),
                'company' => $company_details,
                'projects' => $projects->get()
            ], 200, [], JSON_NUMERIC_CHECK
        );
    }

    public function getFeaturedProjectsByStatus($status) {
        $featured = FeaturedCompanyDetailsView::where('company_id',  Auth::user()->company_id);
        if($status == 'active') {
            $featured->where('subscription_end', '>=', date('Y-m-d'))->whereNotNull('id');
        }
        else {
            $featured->where('subscription_end', '<', date('Y-m-d'))->whereNotNull('id');
        }
        
        return response()->json($featured->get());
    }

    public function getJobVacancies($id) {
        $vacancies = JobVacancy::where('project_id', $id);
        return response()->json($vacancies->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function saveJobVacancy(Request $request) {
        $project = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'p.id', '=', 'i.project_id')
            ->where('p.id', $request->project_id)
            ->select('i.*')
            ->first();
        if(date('Y-m-d') <= $project->subscription_end) {
            $vacancies = JobVacancy::where('project_id', $request->project_id);
            if($vacancies->count() < ($project->allowed_titles + $project->additional_title)) {
                if($request->id > 0) {
                    $v = JobVacancy::find($request->id);
                    $v->job_title = $request->job_title;
                    $v->job_description = $request->job_description;
                    $v->qualifications = $request->qualifications;
                    $v->status = $request->status ? $request->status : 0;
                    $v->job_vacancies = $request->job_vacancies;
                    $v->compensation = $request->compensation;
                    $v->save();
                }
                else {
                    $v = new JobVacancy();
                    $v->project_id = $request->project_id;
                    $v->job_title = $request->job_title;
                    $v->job_description = $request->job_description;
                    $v->qualifications = $request->qualifications;
                    $v->status = $request->status ? $request->status : 0;
                    $v->job_vacancies = $request->job_vacancies;
                    $v->compensation = $request->compensation;
                    $v->save();
                }
        
                return response()->json($v, 200, [], JSON_NUMERIC_CHECK);
            }
            else {
                return response()->json(['message' => 'Limit has been reached'], 403, [], JSON_NUMERIC_CHECK);
            }
        }
        else {
            return response()->json(['message' => 'Subscription Expired'], 403, [], JSON_NUMERIC_CHECK);
        }
    }

    public function deleteJobVacancy($id) {
        $v = JobVacancy::find($id);
        $v->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function applicants() {
        return view('client.featured.applicants');
    }

    public function getApplicants() {
        $applicants = FeaturedCompanyApplicant::where('company_id', Auth::user()->company_id)->orderBy('id', 'DESC');
        return response()->json($applicants->get(), 200, [], JSON_NUMERIC_CHECK);
    }
}
