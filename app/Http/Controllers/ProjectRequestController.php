<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\CompanyProjectSummary;
use App\CompanyProject;
use App\CompanyProjectInfo;
use App\CompanyProjectSOA;
use App\VirtualEvent;
use Auth;
use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;
use App\Services\ProjectService;

class ProjectRequestController extends Controller
{
    public function index() {
        if(Auth::user()->account_type == 'finance') {
            return view('projects.finance.index');
        }
        elseif(Auth::user()->account_type == 'company') {
            return view('projects.client.index');
        }
        elseif(Auth::user()->account_type == 'user-database') {
            return redirect('/companies/list');
        }
        else {
            return view('projects.index');
        }
    }

    public function getProjectRequests(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Project Requests has been loaded',
            'data' => $projectService->getProjectRequests()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getApprovedProjectRequests(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Approved Project Requests has been loaded',
            'data' => $projectService->getApprovedProjectRequests()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }
    
    public function getCancelledProjectRequests(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Cancelled Project Requests has been loaded',
            'data' => $projectService->getCancelledProjectRequests()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }
    
    public function getActivatedProjectRequests(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Activated Project Requests has been loaded',
            'data' => $projectService->getActivatedProjectRequests()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getProjectsWithSoa(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Activated Project Requests has been loaded',
            'data' => $projectService->getProjectsWithSoa()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getProjectsWithCollection(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Projects with collections has been loaded',
            'data' => $projectService->getProjectsWithCollection()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getAllProjects(ProjectService $projectService) {
        $response = [
            'status' => 'success',
            'message' => 'Projects with collections has been loaded',
            'data' => $projectService->getAllProjects()
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function acceptProject($id) {
        $project = CompanyProject::find($id);
        $project->handler_id = Auth::user()->id;
        $project->request_status = 1;
        $project->save();
    }

    public function approveProject($id) {
        $project = CompanyProject::find($id);
        $project->request_status = 2;
        $project->save();

        return response()->json(['status' => 'success']);
    }

    public function declineProject($id) {
        $projects = CompanyProject::find($id);
        $projects->request_status = 3;
        $projects->save();

        return response()->json(['status' => 'success']);
    }

    public function updateProjectStatus($id, $status) {
        $project = CompanyProject::find($id);
        $project->project_status = $status;
        $project->activation_date = $status == 2 ? date('Y-m-d') : null;
        $project->save();

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function generateCode(Request $request, $id) {
        $project_details = CompanyProjectInfo::where('project_id', $id)->first();
        if(is_object($project_details)) {
            $project_info = CompanyProjectInfo::find($project_details->id);
        }
        else {
            $project_info = new CompanyProjectInfo();
        }
        
        if($request->category_id == 1) {
            $project_info->project_id = $id;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->allow_edit = $request->allow_edit;
            $project_info->package_type = $request->package_type;
            $project_info->generated_code = $request->generated_code;
            $project_info->save();
        }
        elseif($request->category_id == 2) {
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->generated_code = $request->generated_code;
            $project_info->project_id = $id;
            $project_info->save();

            $project = CompanyProject::find($id);
            $project->event_id = $request->event_id;
            $project->save();
        }
        elseif($request->category_id == 3) {
            $project_info->project_id = $id;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->allow_edit = $request->allow_edit;
            $project_info->package_type = $request->package_type;
            $project_info->generated_code = $request->generated_code;
            $project_info->save();

            $project = CompanyProject::find($id);
            $project->event_id = $request->event_id;
            $project->save();
        }
        elseif($request->category_id == 4) {
            $project_info->project_id = $id;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->request_type = $request->request_type;
            $project_info->project_request_accomplishment = $request->project_request_accomplishment;
            $project_info->generated_code = $request->generated_code;
            
            $project_info->save();

            $project = CompanyProject::find($id);
            $project->event_id = $request->event_id;
            $project->save();
        }
        elseif($request->category_id == 6) {
            $project_info->project_id = $id;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->request_type = $request->request_type;
            $project_info->project_request_accomplishment = $request->project_request_accomplishment;
            $project_info->generated_code = $request->generated_code;
            $project_info->package_type = $request->package_type;
            $project_info->allow_edit = $request->allow_edit;
            $project_info->save();

            $project = CompanyProject::find($id);
            $project->event_id = $request->event_id;
            $project->save();
        }
        elseif($request->category_id == 7) {
            $project_info->project_id = $id;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->request_type = $request->request_type;
            $project_info->project_request_accomplishment = $request->project_request_accomplishment;
            $project_info->generated_code = $request->generated_code;
            $project_info->package_type = $request->package_type;
            $project_info->allow_edit = $request->allow_edit;
            $project_info->save();

            $project = CompanyProject::find($id);
            if($project->event_id) {
                $event = VirtualEvent::find($project->event_id);
            }
            else {
                $event = new VirtualEvent();
            }
            
            $event->event_id = 'Not Set';
            $event->event_title = 'Not Set';
            $event->company_id = $project->company_id;
            $event->event_type = 2;
            $event->start_date = $project_info->subscription_start;
            $event->end_date = $project_info->subscription_end;
            $event->save();

            $project->event_id = $event->id;
            $project->save();
        }
        elseif($request->category_id == 8) {
            $project_info->allowed_titles = $request->allowed_titles;
            $project_info->additional_title = $request->additional_title;
            $project_info->bill_to = $request->bill_to;
            $project_info->particulars = $request->particulars;
            $project_info->subtotal = (string) $request->subtotal;
            $project_info->tax = (string) $request->tax;
            $project_info->total_amount = (string) $request->total;
            $project_info->generated_code = $request->generated_code;
            $project_info->project_id = $id;
            $project_info->subscription_start = date('Y-m-d', strtotime($request->subscription_start));
            $project_info->subscription_end = date('Y-m-d', strtotime($request->subscription_end));
            $project_info->subscription_duration = $request->subscription_duration;
            $project_info->save();
        }

        return response()->json($request->all());
        $response = [
            'status' => 'success',
            'message' => 'Generated Code has been submitted.',
        ];

        return response()->json($response);
    }

    public function exportDataToExcel(Request $request, ProjectService $projectService) {
        if($request->type == 'approved') {
            $filename = $projectService->exportApprovedProjectRequest();
        }
        elseif($request->type == 'activated') {
            $filename = $projectService->exportActivatedProjectRequests();
        }
        elseif($request->type == 'soa-created') {
            $filename = $projectService->exportProjectsWithSoa();
        }
        elseif($request->type == 'collected') {
            $filename = $projectService->exportProjectsWithCollection();
        }
        elseif($request->type == 'all') {
            $filename = $projectService->exportAllProjects();
        }

        return response()->json(['filename' => $filename]);
    }

    public function getRequestDetails($details) {
        $details = json_decode($details);
        $event_details = '';
        foreach($details as $key => $d) {
            $event_details .= strtoupper($key) . ' : ' . $d . "\n";
        }

        return $event_details;
    }

    public function getSOADetails($id) {
        $soa = CompanyProjectSOA::find($id);
        
        return view('projects.soa-details', ['soa' => $soa]);
    }

    public function updateSOAStatus($id, $status) {
        $soa = CompanyProjectSOA::find($id);
        $soa->soa_status = $status;
        $soa->save();

        return redirect('/projects/requests/list');
    }

}
