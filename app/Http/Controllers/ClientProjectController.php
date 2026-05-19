<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CompanyProject;
use App\CompanyProjectInfo;
use App\CompanyProjectQuotation;
use App\CompanyProjectSummary;
use App\CompanyProjectSOA;
use App\JobVacancy;
use App\JobVacancyExclusive;
use App\Company;
use DB;
use Auth;
use PDF;

class ClientProjectController extends Controller
{
    
    public function getProjects() {
        $projects = DB::table('company_projects as p')
            ->leftJoin('job_fair_categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin('company_project_quotations as q', 'q.project_id', '=', 'p.id')
            ->leftJoin('users as u', 'u.id', '=', 'p.handler_id')
            ->leftJoin('company_project_info as i','i.project_id', '=', 'p.id')
            ->select('p.*', 
                'c.description as category', 
                'u.name as handler', 
                'q.id as quotation_id',
                'q.signed_quotation', 
                'q.quotation_date', 
                'q.subtotal',
                'q.quotation_number',
                'q.quotation_status',
                'i.generated_code', 
                DB::RAW('(SELECT COUNT(id) FROM virtual_event_rooms as room WHERE room.project_id=p.id AND applicant_in=1) as total_applications'))
            ->where('p.company_id', Auth::user()->company_id)
            ->orderBy('p.id', 'DESC');

        return response()->json($projects->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function submitProjectRequest($id, Request $request) {
        $project = new CompanyProject();
        $project->category_id = $id;
        $project->company_id = Auth::user()->company_id;
        $project->requested_by = Auth::user()->name;
        $project->request_status = 4;
        $project->project_status = 1;

        if($id == 1) {
            $params = json_decode($request->getContent());

            $details = [
                'event_id' => $params->event_id,
                'dates' => $params->dates,
                'time' => $params->time_from . ' - ' . $params->time_to,
                'venue' => $params->venue
            ];
            $project->request_details = json_encode($details);
            $project->event_id = $params->eid;

            $project->save();
        }
        else if($id == 2) {
            $params = json_decode($request->getContent());

            $details = [
                'from' => date('Y-m-d', strtotime($params->event_date)),
                'to' => date('Y-m-d', strtotime($params->end_date)), 
                'prefered_hiring_process' => $params->prefered_hiring_process
            ];
            $project->request_details = json_encode($details);
            $project->save();

            foreach($params->job_vacancies as $j) {
                $vacancy = new JobVacancyExclusive();
                $vacancy->company_id = Auth::user()->company_id;
                $vacancy->project_id = $project->id;
                $vacancy->job_title = $j->job_title;
                $vacancy->job_vacancies = $j->job_vacancies;
                $vacancy->qualifications = $j->qualifications;
                $vacancy->save();
            }

        }
        else if($id == 3) {
            $params = json_decode($request->getContent());

            $details = [
                'brief_description_of_your_special_event' => $params->special_event_description,
            ];
            $project->request_details = json_encode($details);

            $project->save();
        }
        else if($id == 4) {
            $params = json_decode($request->getContent());

            $details = [
                'brief_description_of_your_request' => $params->request_description,
                'date_of_completion' => $params->completion_date ? date('M d, Y', strtotime($params->completion_date)) : 'Not Specified'
            ];
            $project->request_details = json_encode($details);

            $project->save();
        }

        else if($id == 6) {
            $params = json_decode($request->getContent());

            $package_type = [];
            $details = [
                'start_date' => $params->start_date ? date('M d, Y', strtotime($params->start_date)) : 'Not Specified',
                'end_date' => $params->end_date ? date('M d, Y', strtotime($params->end_date)) : 'Not Specified',
                'package_type' => $params->package_type == 1 ? 'Major Sponsor' : ($params->package_type == 2 ? 'Minor Sponsor' : 'Exhibitor')
            ];
            $project->event_id = $params->event_id;
            $project->request_details = json_encode($details);
            $project->save();

            $project_info = new CompanyProjectInfo();
            $project_info->package_type = $params->package_type;
            $project_info->save();
        }

        else if($id == 6) {
            $params = json_decode($request->getContent());

            $package_type = [];
            $details = [
                'start_date' => $params->start_date ? date('M d, Y', strtotime($params->start_date)) : 'Not Specified',
                'end_date' => $params->end_date ? date('M d, Y', strtotime($params->end_date)) : 'Not Specified',
                'package_type' => $params->package_type == 1 ? 'Major Sponsor' : ($params->package_type == 2 ? 'Minor Sponsor' : 'Exhibitor')
            ];
            $project->event_id = $params->event_id;
            $project->request_details = json_encode($details);
            $project->save();

            $project_info = new CompanyProjectInfo();
            $project_info->package_type = $params->package_type;
            $project_info->save();
        }

        else if($id == 7) {
            $params = json_decode($request->getContent());

            $package_type = [];
            $details = [
                'start_date' => $params->start_date ? date('M d, Y', strtotime($params->start_date)) : 'Not Specified',
                'end_date' => $params->end_date ? date('M d, Y', strtotime($params->end_date)) : 'Not Specified',
                'prefered_hiring_process_during_virtual_event' => isset($params->prefered_hiring_process_during_virtual_event) ? $params->prefered_hiring_process_during_virtual_event : null
            ];
            $project->request_details = json_encode($details);
            $project->company_id = Auth::user()->company_id;
            $project->save();

            $project_info = new CompanyProjectInfo();
            $project_info->project_id = $project->id;
            $project_info->subscription_start = $params->start_date ? date('Y-m-d', strtotime($params->start_date)) : null;
            $project_info->subscription_end = $params->end_date ? date('Y-m-d', strtotime($params->end_date)) : null;
            $project_info->save();
        }

        else if($id == 8) {
            $params = json_decode($request->getContent());
            $details = [
                'allowed_job_titles' => $params->minimum_job_title,
                'additional_titles' => $params->additional_title,
                'estimated_date_of_activation' => date('m/d/Y', strtotime($params->estimated_activation_date)),
                'duration' => $params->duration,
            ];

            $project->request_details = json_encode($details);
            $project->save();

            $project_info = new CompanyProjectInfo();
            $project_info->project_id = $project->id;
            $project_info->allowed_titles = $params->minimum_job_title;
            $project_info->additional_title = $params->additional_title;
            $project_info->subscription_start = date('Y-m-d', strtotime($params->estimated_activation_date));
            $project_info->subscription_duration = $params->duration;
            $project_info->subscription_end = date('Y-m-d', strtotime($params->estimated_activation_date . ' +' . $params->duration . ' days'));
            $project_info->save();
        }


        return response()->json($project);
    }

    public function submitSignedQuotation($id, Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = $request->quotation_number . '-signed.' . strtolower($file->getClientOriginalExtension());
            $file->move(public_path('uploads/projects/' . $request->project_id . '/quotation'), $filename);

            $quotation = CompanyProjectQuotation::find($id);
            $quotation->signed_quotation = $filename;
            $quotation->save();

            return response()->json([
                'status' => 'success', 
                'data' => $quotation
            ]);
        }
        
        return response()->json([
            'status' => 'failed',
            'message' => 'Quotation File not found.'
        ]);
    }

    public function add() {
        return view('projects.client.add');
    }

    public function deleteRequest($id) {
        $project = CompanyProject::find($id);
        $project->delete();
        $project_info = CompanyProjectInfo::where('project_id', $id)->delete();
    
        return response()->json([
            'status' => 'success'
        ], 201);
    }


    public function projectSummary() {
        return view('projects-summary.client.index');
    }

    public function getProjectSummary() {
        $projects_summary = DB::table('projects_summary_view as p')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('project_payment_collections as pc', 'pc.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as ve', 've.id', '=', 'p.event_id')
            ->where('p.company_id', Auth::user()->company_id)
            ->where('p.request_status', 2)
            ->where('p.project_status', 2)
            ->select('p.*','ve.event_id', 've.event_title', 've.start_date', 've.end_date', 've.duration' , 'i.generated_code', 'pc.amount_collected', 'pc.date_collected', 'pc.amount_2307', 'pc.file_2307', 'pc.or_number', 'pc.or_file');
        
        $company = Company::find(Auth::user()->company_id);
        return response()->json(['projects' => $projects_summary->get(), 'company' => $company]);
    }

    public function submitSignedSOA($id, Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = $request->soa_number . '-signed.' . $file->getClientOriginalExtension();
            $soa = CompanyProjectSOA::find($id);
            $soa->signed_soa = $filename;
            $soa->save();

            $file->move(public_path('uploads/projects/' . $soa->project_id . '/soa'), $filename);

            return response()->json(['status' => 'success', 'message' => 'File has been uploaded.']);
        }
        else {
            return response()->json(['status' => 'failed', 'message' => 'File not found.']);
        }
    }

    public function generatePDF($id) {
        $soa = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('company_directory_summaries as d', 'd.id', '=', 'p.biller_id')
            ->leftJoin('company_payment_collections as b', 'b.id', '=', 'i.bill_to')
            ->leftJoin('events_view as e', 'e.id', '=', 'p.event_id')
            ->where('p.id', $id)
            ->select('p.*', 
                'c.company_name', 
                'c.office_address', 
                'c.tin', 
                'c.tax_type', 
                'c.certificate_number', 
                'c.certificate_issue_date', 
                'c.certificate_exp_date', 
                'c.will_deduct', 
                'c.required_po', 
                'c.payment_mode', 
                'c.billing_delivery',
                'c.tax_type',
                'c.non_vat_type',
                'i.bill_to',
                'd.contact_person', 
                'd.ext', 
                'e.dates', 
                'e.event_id', 
                'e.title',
                'e.location',
                'i.package_type', 
                'i.request_type', 
                'i.project_request_accomplishment',
                'b.contact_person as authorized_signatory', 
                'b.position', 
                'b.department', 
                'b.billing_address', 
                'b.primary_email', 
                'b.personal_mobile', 
                'b.landline', 
                'b.ext')
            ->first();
        
        $pdf = PDF::loadView('projects.finance.soa-pdf', [
            'soa' => $soa,
            'tax_types' => [
                1 => 'Vatable',
                2 => 'Non-Vatable',
                3 => 'Peza'
            ],
            'payment_modes' => [
                1 => 'Check',
                2 => 'Cash',
                3 => 'Bank Transfer'
            ]
        ])->setOptions(['isRemoteEnabled' => true, 'dpi' => 100])->setPaper('a4', 'portrait');

        return $pdf->stream($soa->soa_number . '.pdf');
    }
    
}
