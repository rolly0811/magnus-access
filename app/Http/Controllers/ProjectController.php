<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Company;
use App\CompanyProject;
use App\CompanyProjectInfo;
use App\CompanyProjectQuotation;
use App\CompanyProjectQuotationItem;
use App\CompanyProjectSummary;
use App\PaymentCollection;
use App\DirectorySummary;
use Auth;
use PDF;
class ProjectController extends Controller
{
    public function index() {
    	return view('company.project.index');
    }

    public function quotation() {
        return view('company.project.quotation.add');
    }

    public function editQuotation() {
        return view('company.project.quotation.edit');
    }

    public function getProjects($id) {
        $company = Company::find($id);
        $projects = CompanyProjectSummary::where('company_id', $id);
        $response = [
            'status' => 'success',
            'message' => 'Load company projects',
            'data' => [
                'projects' => $projects->get(),
                'company' => $company
            ]
        ];

        return response()->json($response);
    } 

    public function getQuotationDetails($id) {
        $project = CompanyProject::find($id);
        
        $quotation = DB::table('company_projects as p')
            ->leftJoin('company_project_quotations as q', 'q.project_id', '=', 'p.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->select('c.*','p.*', 'q.*', 'q.id as quotation_id', 'p.id as project_id')
            ->where('p.id', $id)
            ->first();
        
        $company = Company::find($quotation->company_id);
        $billing_info = DirectorySummary::where('company_id', $quotation->company_id);
        $contact_person = $quotation->directory_summary_id ? DirectorySummary::find($quotation->directory_summary_id) : [];
        $response = [
            'status' => 'success',
            'message' => 'Quotation has been loaded',
            'data' => [
                'quotation' => $quotation,
                'company' => $company,
                'billing_info' => $billing_info->get(),
                'contact_person' => $contact_person
            ]
        ];

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function quotationPDF($code) {
        $quotation_details = CompanyProjectQuotation::where('quotation_number', $code)->first();
        $quotation = DB::table('company_projects as p')
            ->leftJoin('company_project_info as i', 'p.id', '=', 'i.project_id')
            ->leftJoin('company_project_quotations as q', 'q.project_id', '=', 'p.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('users as u', 'p.handler_id', '=', 'u.id')
            ->leftJoin('job_fair_categories as cat', 'cat.id', '=', 'p.category_id')
            ->select(
                    'c.*','p.*', 
                    'u.name as handler_name', 
                    'cat.description as category',
                    'q.quotation_number', 
                    'q.quotation_date', 
                    'q.signed_quotation', 
                    'q.particulars',
                    'q.subtotal', 
                    'q.tax', 
                    'q.total', 
                    'q.directory_summary_id', 
                    'q.remarks',
                    'q.po_number',
                    'q.po_amount',
                    'q.authorized_signatory',
                    'q.position',
                    'i.bill_to'
                )
            ->where('p.id', $quotation_details->project_id)
            ->first();

        
        $company = Company::find($quotation->company_id);
        $directory = DirectorySummary::find($quotation->directory_summary_id);
        $payment_modes = ['', 'CHECK', 'CASH', 'BANK TRANSFER'];
        $billing_deliveries = ['', 'EMAIL', 'MEI SYSTEM', 'HAND DELIVERED'];
        // return view('company.project.quotation.pdf', [
        //     'company' => $company, 
        //     'quotation' => $quotation, 
        //     'directory' => $directory, 
        //     'payment_modes' => $payment_modes,
        //     'deliveries' => $billing_deliveries
        // ]);
        $pdf = PDF::loadView('company.project.quotation.pdf', [
            'company' => $company, 
            'quotation' => $quotation, 
            'directory' => $directory, 
            'payment_modes' => $payment_modes,
            'deliveries' => $billing_deliveries
        ])->setOptions(['isRemoteEnabled' => true, 'dpi' => 100])->setPaper('a4', 'portrait');

        return $pdf->stream($quotation->quotation_number . '.pdf');
    }

    public function quotationPreview($code) {
        $quotation = CompanyProjectQuotation::where('quotation_number', $code);
        return view('company.project.quotation.preview', ['code' => $code, 'quotation' => $quotation->first()]);
    }

    public function viewQuotationPDFDetails($code) {
        $quotation = CompanyProjectQuotation::where('quotation_number', $code);
        return view('company.project.quotation.details', ['code' => $code, 'quotation' => $quotation->first()]);
    }

    public function updateQuotationStatus($code, $status) {
        $quotation = CompanyProjectQuotation::where('quotation_number', $code)->update([
            'quotation_status' => $status
        ]);

        return redirect('/projects/requests/list');
    }

    public function submitQuotationDetails(Request $request) {
        try {
            $project = CompanyProject::find($request->project_id);
            $project->fcode = $request->fcode;
            $project->save();

            $quotation = new CompanyProjectQuotation();
            $quotation->project_id = $request->project_id;
            $quotation->directory_summary_id = $request->contact_person_id;
            $quotation->quotation_number = $request->quotation_number;
            $quotation->quotation_date = date('Y-m-d');
            $quotation->subtotal = (string) $request->subtotal;
            $quotation->tax = (string) $request->vat_amount;
            $quotation->total = (string) $request->total;
            $quotation->particulars = $request->particulars;
            $quotation->remarks = $request->remarks;
            $quotation->po_number = $request->po_number;
            $quotation->po_amount = $request->po_amount;
            $quotation->handler = Auth::user()->name;
            $quotation->authorized_signatory = $request->authorized_signatory;
            $quotation->position = $request->position;
            $quotation->save();

            $project_info = CompanyProjectInfo::where('project_id', $request->project_id);
            $project_info->update([
                'particulars' => $quotation->particulars,
                'subtotal' => $quotation->subtotal,
                'total_amount' => $quotation->total,
                'tax' => $quotation->tax
            ]);
                
            
            $response = [
                'status' => 'success',
                'message' => 'Quotation has been submitted',
                'data' => [
                    'quotation' => $quotation
                ]
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            DB::rollback();

            print_r($e);
            return response()->json(['status' => 'failed', 'message' => $e->message]);
        }

    }

    public function updateQuotationDetails(Request $request) {
        DB::beginTransaction();
        try {
            $project = CompanyProject::find($request->project_id);
            $project->fcode = $request->fcode;
            $project->save();

            $quotation = CompanyProjectQuotation::find($request->quotation_id);
            $quotation->directory_summary_id = $request->directory_summary_id;
            $quotation->subtotal = $request->subtotal;
            $quotation->tax = $request->tax;
            $quotation->total = $request->total;
            $quotation->particulars = $request->particulars;
            $quotation->remarks = $request->remarks;
            $quotation->po_number = $request->po_number;
            $quotation->po_amount = $request->po_amount;
            $quotation->quotation_status = 1;
            $quotation->authorized_signatory = $request->authorized_signatory;
            $quotation->position = $request->position;
            $quotation->save();

            $project_info = CompanyProjectInfo::where('project_id', $request->project_id);
            $project_info->update([
                'particulars' => $quotation->particulars,
                'subtotal' => $quotation->subtotal,
                'total_amount' => $quotation->total,
                'tax' => $quotation->tax
            ]);

            $response = [
                'status' => 'success',
                'message' => 'Quotation has been updated',
                'data' => [
                    'quotation' => $quotation
                ]
            ];

            DB::commit();
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (\Exception $e) {
            DB::rollback();

            print_r($e);
            return response()->json(['status' => 'failed', 'message' => $e->message]);
        }
    }
}
