<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\CompanyProjectSummary;
use App\PaymentCollection;
use App\ProjectPaymentCollection;
use App\CompanyProject;
class FinanceProjectController extends Controller
{
    public function getProjects() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('project_payment_collections as pc', 'pc.project_id', '=', 'p.id')
            ->where('p.quotation_status', '2')
            ->where('p.project_status', '<' , 3)
            ->orderBy('p.id', 'DESC')
            ->select('p.*', 
                'i.generated_code',
                'i.package_type', 
                'i.allowed_titles', 
                'i.additional_title', 
                'i.subscription_duration',
                'i.subscription_start',
                'i.subscription_end',
                'i.particulars',
                'i.total_amount',
                'i.project_request_accomplishment',
                'i.bill_to',
                'c.company_name',
                'pc.id as payment_collection_id',
                'pc.payment_collection_contact_id',
                'pc.payment_mode',
                'pc.bank',
                'pc.check_number',
                'pc.amount_collected',
                'pc.date_collected',
                'pc.or_number',
                'pc.or_file',
                'pc.atc',
                'pc.wht_income_payments',
                'pc.income_payment_amount',
                'pc.file_2307',
                'pc.amount_2307',
                'pc.tax_witheld',
                'pc.collection_remarks',
                'pc.quarter',
                'pc.payor_name',
                'pc.billing_address'
            );
        return response()->json($projects->get());
    }

    public function getPaymentCollectionContacts($id) {
        $collections = PaymentCollection::where('company_id', $id);
        return response()->json($collections->get());
    }

    public function submitPaymentCollection($id, Request $request) {
        if($request->id) {
            $collection = ProjectPaymentCollection::find($request->id);
        }
        else {
            $collection = new ProjectPaymentCollection();
            $collection->project_id = $request->project_id;
        }

        if($request->hasFile('file_2307')) {
            $file = $request->file('file_2307');
            $filename = '2307.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads/projects/' . $request->project_id . '/collections'), $filename);
            
            $collection->file_2307 = $filename;
        }

        if($request->hasFile('or_file')) {
            $or_file = $request->file('or_file');
            $or_filename = 'Official-Receipt.' . $or_file->getClientOriginalExtension();
            $or_file->move(public_path('/uploads/projects/' . $request->project_id . '/collections'), $or_filename);

            $collection->or_file = $or_filename;
        }

        $collection->payment_collection_contact_id = $request->payment_collection_contact_id;
        $collection->payor_name = $request->payor_name;
        $collection->billing_address = $request->billing_address;
        $collection->payment_mode = $request->payment_mode;
        $collection->bank = $request->bank;
        $collection->check_number = $request->check_number ? $request->check_number : null;
        $collection->amount_collected = $request->amount_collected;
        $collection->date_collected = date('Y-m-d', strtotime($request->date_collected));
        $collection->or_number = $request->or_number;
        $collection->atc = $request->atc;
        $collection->wht_income_payments = $request->wht_income_payments;
        $collection->income_payment_amount = $request->income_payment_amount;
        $collection->amount_2307 = $request->amount_2307;
        $collection->tax_witheld = $request->tax_witheld;
        $collection->collection_remarks = $request->collection_remarks;
        $collection->quarter = $request->quarter;
        $collection->save();

        $project = CompanyProject::find($collection->project_id);
        $project->finance_remarks = $request->finance_remarks;
        $project->save();

        return response()->json($collection);
    }
}
