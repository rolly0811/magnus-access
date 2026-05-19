<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\CompanyProjectSummary;
use App\CompanyProjectSOA;
use App\CompanyProjectQuotation;
use App\DirectorySummary;
use App\Event;
use PDF;

class SOAController extends Controller
{
    public function index() {
        return view('projects.finance.soa');
    }

    public function getSOADetails($id) {
        $project = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('company_payment_collections as b', 'b.id', '=', 'i.bill_to')
            ->where('p.id', $id)
            ->select('p.*', 'i.*', 'c.*', 
                'b.contact_person as authorized_signatory', 
                'b.position', 
                'b.department', 
                'b.billing_address', 
                'b.primary_email', 
                'b.personal_mobile', 
                'b.landline', 
                'b.ext')
            ->first();
        $directory_summary = DirectorySummary::where('company_id', $project->company_id)->orderBy('contact_person', 'ASC');
        $event = DB::table('events as e')
            ->leftJoin('event_dates as d', 'e.id', '=', 'd.event_id')
            ->select('e.event_id', 'e.title', 'e.location', DB::raw('GROUP_CONCAT(DATE_FORMAT(d.event_date, "%b-%d %y")) as dates'))->groupBy('d.event_id');
        
        return response()->json([
            'project' => $project, 
            'directory_summary' => $directory_summary->get(),
            'event' => $event->first()], 200, [], JSON_NUMERIC_CHECK);
    }

    public function updateSOADetails($id, Request $request) {
        if($request->soa_id) {
            $soa = CompanyProjectSOA::find($request->soa_id);
        }
        else {
            $soa = new CompanyProjectSOA();
        }

        if($soa->soa_status == 2) {
            return response()->json($soa);
        }

        $soa->project_id = $id;
        $soa->biller_id = $request->biller_id;
        $soa->soa_number = $request->soa_number;
        $soa->soa_date = date('Y-m-d', strtotime($request->soa_date));
        $soa->soa_due_date = $request->soa_due_date ? date('Y-m-d', strtotime($request->soa_due_date)) : null;
        $soa->particulars = $request->particulars;
        $soa->subtotal = (string) $request->soa_subtotal;
        $soa->tax = (string) $request->soa_tax;
        $soa->total = (string) $request->soa_total;
        $soa->worded_amount = ucwords($request->worded_amount);
        $soa->payment_due_date = $request->payment_due_date ? date('Y-m-d', strtotime($request->payment_due_date)) : null;
        $soa->handler = Auth::user()->name;
        $soa->finance_head = $request->finance_head;
        $soa->soa_status = 1;
        $soa->additional_notes = $request->additional_notes;
        $soa->business_style = $request->business_style;
        $soa->save();

        $quotation = CompanyProjectQuotation::where('project_id', $id)
            ->update([
                'po_number' => $request->po_number,
                'po_amount' => $request->po_amount
             ]);

        return response()->json($soa);
    }

    //company_id, 'd.contact_person', 'd.position', 'd.department', 'd.branch_address', 'd.primary_email', 'd.secondary_email', 'd.personal_mobile', 'd.company_mobile', 'd.landline', 'd.ext'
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

    public function preview($id) {
        return view('projects.finance.soa-preview', ['id' => $id]);
    }

    public function uploadSignedSOA(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = $request->soa_number . '-signed.' . $file->getClientOriginalExtension();
            
            $soa = CompanyProjectSOA::find($request->id);
            $soa->signed_soa = $filename;
            $soa->save();

            $file->move(public_path('/uploads/projects/' . $request->project_id . '/soa'), $filename);

            return response()->json($soa);
        }
        else {
            return response()->json(['status' => 'failed', 'message' => 'SOA File is required.'], 400);
        }
        // $soa = CompanyProjectSOA::find($request->id);
    }

    public function deleteSOA($id) {
        $soa = CompanyProjectSOA::find($id);
        $soa->delete();

        return response()->json(['status' => 'success']);
    }

}
