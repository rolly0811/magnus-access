<?php

namespace App\Services;

use DB;
use Excel;
use Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProjectService
{
    public function getProjectRequests() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.request_status', '<', 2) //Means the project request is on-process/declined
            ->orWhere('p.request_status', 4)
            ->selectRaw('p.*, c.company_name, e.event_id as event_id_str, e.event_title')
            ->groupBy('p.id')
            ->orderBy('p.id', 'DESC');

        return $projects->get();
    }

    public function getApprovedProjectRequests() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.request_status', 2) //means the project request has been approved
            ->where('p.project_status', 1) //Means the projects that are not activated
            ->select('p.*', 'c.company_name', 
                'i.id as info_id',
                'i.generated_code', 
                'i.package_type', 
                'i.request_type',
                'i.allowed_titles',
                'i.additional_title',
                'i.subscription_duration',
                'i.subscription_start',
                'i.subscription_end',
                'i.particulars as info_particulars',
                'i.total_amount',
                'i.project_request_accomplishment',
                'i.bill_to as code_billed_to',
                'i.allow_edit',
                'e.event_id as event_id_str',
                'e.event_title'
            )->orderBy('p.id', 'DESC')
            ->groupBy('p.id');

        return $projects->get();
    }

    public function getCancelledProjectRequests() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.project_status', 3) //means the project request has been cancelled
            ->select('p.*', 'c.company_name', 
                'i.id as info_id',
                'i.generated_code', 
                'i.package_type', 
                'i.request_type',
                'i.allowed_titles',
                'i.additional_title',
                'i.subscription_duration',
                'i.subscription_start',
                'i.subscription_end',
                'i.particulars as info_particulars',
                'i.total_amount',
                'i.project_request_accomplishment',
                'i.bill_to as code_billed_to',
                'i.allow_edit',
                'e.event_id as event_id_str',
                'e.event_title'
            )->orderBy('p.id', 'DESC');

        return $projects->get();
    }

    public function getActivatedProjectRequests() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.request_status', 2) //means the project request has been approved
            ->where('p.project_status', 2) //Means the projects that are activated
            ->whereNull('p.soa_id') //SOA has created
            ->select('p.*', 'c.company_name', 
                'i.generated_code', 
                'i.package_type', 
                'i.request_type',
                'i.allowed_titles',
                'i.additional_title',
                'i.subscription_duration',
                'i.subscription_start',
                'i.subscription_end',
                'i.particulars',
                'i.total_amount',
                'i.project_request_accomplishment',
                'i.bill_to as code_billed_to',
                'i.allow_edit',
                'e.event_id as event_id_str',
                'e.event_title',
            )->groupBy('p.id')->orderBy('p.id', 'DESC');

        return $projects->get();
    }

    public function getProjectsWithSoa() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('project_payment_collections as pc', 'pc.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.request_status', 2) //means the project request has been approved
            ->where('p.project_status', 2) //Means the projects that are activated
            ->whereNotNull('p.soa_id') //SOA has created
            ->whereNull('pc.id') //No Collection
            ->select('p.*', 'c.company_name', 
                'i.generated_code', 
                'i.package_type', 
                'i.request_type',
                'i.allowed_titles',
                'i.additional_title',
                'i.subscription_duration',
                'i.subscription_start',
                'i.subscription_end',
                'i.particulars',
                'i.total_amount',
                'i.project_request_accomplishment',
                'i.bill_to as code_billed_to',
                'i.allow_edit',
                'e.event_id as event_id_str',
                'e.event_title'
            )->orderBy('p.id', 'DESC');

        return $projects->get();
    }

    public function getProjectsWithCollection() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('project_payment_collections as pc', 'pc.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.quotation_status', '2')
            ->whereNotNull('pc.id')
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
                'e.event_id as event_id_str',
                'e.event_title'
            );
        
        return $projects->get();
    }

    public function getAllProjects() {
        $projects = DB::table('projects_summary_view as p')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->leftJoin('company_project_info as i', 'i.project_id', '=', 'p.id')
            ->leftJoin('project_payment_collections as pc', 'pc.project_id', '=', 'p.id')
            ->leftJoin('virtual_events as e', 'e.id', '=', 'p.event_id')
            ->where('p.quotation_status', '2')
            ->whereNotNull('pc.id')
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
                'c.tin',
                'c.office_address',
                'c.office_municipality',
                'c.certificate_number',
                'c.certificate_issue_date',
                'pc.id as payment_collection_id',
                'pc.payment_collection_contact_id',
                'pc.payment_mode',
                'pc.bank',
                'pc.check_number',
                'pc.amount_collected',
                'pc.date_collected',
                'pc.or_number',
                'pc.or_file',
                'pc.payor_name',
                'pc.billing_address',
                'pc.atc',
                'pc.wht_income_payments',
                'pc.income_payment_amount',
                'pc.file_2307',
                'pc.amount_2307',
                'pc.tax_witheld',
                'pc.collection_remarks',
                'pc.quarter',
                'e.event_id as event_id_str',
                'e.event_title'
            );
        
        return $projects->get();
    }

    public function exportApprovedProjectRequest() {
        $projects = $this->getApprovedProjectRequests();

        $columns = [
            'Company',
            'Requested By',
            'Project Category',
            'Handler',
            'Quotation Number',
            'FCode',
            'Generated Code',
            'Activation Date',
            'SOA Number',
            'SOA Date',
            'SOA Status',
            'Subtotal',
            'Tax',
            'Total',
            'Due Date'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setTitle('SOA');
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('test');

        foreach($columns as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 1, $c);
        }

        foreach($projects as $idx => $p) {
            $row = $idx + 2;
            $sheet->setCellValueByColumnAndRow(1, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(2, $row, $p->requested_by);
            $sheet->setCellValueByColumnAndRow(3, $row, $p->category);
            $sheet->setCellValueByColumnAndRow(4, $row, $p->handler_name);
            $sheet->setCellValueByColumnAndRow(5, $row, $p->quotation_number);
            $sheet->setCellValueByColumnAndRow(6, $row, $p->fcode);
            $sheet->setCellValueByColumnAndRow(7, $row, $p->generated_code);
            $sheet->setCellValueByColumnAndRow(8, $row, $p->activation_date);
            $sheet->setCellValueByColumnAndRow(9, $row, $p->soa_number);
            $sheet->setCellValueByColumnAndRow(10, $row, $p->soa_date);
            $sheet->setCellValueByColumnAndRow(11, $row, $p->soa_status);
            $sheet->setCellValueByColumnAndRow(12, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(13, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(14, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(15, $row, $p->soa_due_date);
            
            // $sheet->setCellValueByColumnAndRow(4, $row, $this->getRequestDetails($p->request_details));
            
            // $sheet->getStyle('D' . $row)
            // ->getAlignment()
            // ->setWrapText(true);
        }

        $filename = date('Ymd-His') . '-approved.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/projects/') . $filename);

        return $filename;
    }
    public function exportActivatedProjectRequests() {
        $projects = $this->getActivatedProjectRequests();

        $columns = [
            'Company',
            'Requested By',
            'Project Category',
            'Handler',
            'Quotation Number',
            'FCode',
            'Generated Code',
            'Activation Date',
            'SOA Number',
            'SOA Date',
            'SOA Status',
            'Subtotal',
            'Tax',
            'Total',
            'Due Date'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setTitle('SOA');
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('test');

        foreach($columns as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 1, $c);
        }

        foreach($projects as $idx => $p) {
            $row = $idx + 2;
            $sheet->setCellValueByColumnAndRow(1, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(2, $row, $p->requested_by);
            $sheet->setCellValueByColumnAndRow(3, $row, $p->category);
            $sheet->setCellValueByColumnAndRow(4, $row, $p->handler_name);
            $sheet->setCellValueByColumnAndRow(5, $row, $p->quotation_number);
            $sheet->setCellValueByColumnAndRow(6, $row, $p->fcode);
            $sheet->setCellValueByColumnAndRow(7, $row, $p->generated_code);
            $sheet->setCellValueByColumnAndRow(8, $row, $p->activation_date);
            $sheet->setCellValueByColumnAndRow(9, $row, $p->soa_number);
            $sheet->setCellValueByColumnAndRow(10, $row, $p->soa_date);
            $sheet->setCellValueByColumnAndRow(11, $row, $p->soa_status);
            $sheet->setCellValueByColumnAndRow(12, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(13, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(14, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(15, $row, $p->soa_due_date);
            
            // $sheet->setCellValueByColumnAndRow(4, $row, $this->getRequestDetails($p->request_details));
            
            // $sheet->getStyle('D' . $row)
            // ->getAlignment()
            // ->setWrapText(true);
        }

        $filename = date('Ymd-His') . '-activated.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/projects/') . $filename);

        return $filename;
    }


    public function exportProjectsWithSoa() {
        $projects = $this->getProjectsWithSoa();

        $columns = [
            'Quarter', 'Remarks', 'SOA', 'Event Name/Request Details', 'Company Name', 'TIN', 'Address', 'Peza Number', 
            'Date Issued', 'Remarks', 'PO (If Applicable)', 'Breakdown', 'Amount', 'Vat', 'Total', 'SOA Date', 
            'SOA Out Sign/Date', 'Date SOA Received', 'Received By', 'Due Date', 'As Of', 'Overdue', 'Collection Date', 
            'Breakdown Amount Collected', 'Amount Collected Per SOA', 'OR Number', 'Mode of Payment', 'Bank', 
            'Check Number', 'Payment Status', '2307 Amount', '2307 Status', 'Christine\'s Remarks', '2307 Amount', 
            'SOA On Hand', '2307 On Hand', 'Remarks', '2307 Received status for Gally', 
            '2307 Clearance', 'ATC Code', 'Address', 'Nature of Payment', 'Amount of Income Payment', 'Tax Rate', 'Amount Withheld', '2307 File Remarks'];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setTitle('SOA');
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('test');

        foreach($columns as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 1, $c);
        }

        foreach($projects as $idx => $p) {
            $row = $idx + 2;
            $sheet->setCellValueByColumnAndRow(1, $row, $p->quarter);
            $sheet->setCellValueByColumnAndRow(2, $row, $p->finance_remarks);
            $sheet->setCellValueByColumnAndRow(3, $row, $p->soa_number);
            $sheet->setCellValueByColumnAndRow(4, $row, $p->event_id);
            $sheet->setCellValueByColumnAndRow(5, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(6, $row, $p->tin);
            $sheet->setCellValueByColumnAndRow(7, $row, $p->office_address);
            $sheet->setCellValueByColumnAndRow(8, $row, $p->certificate_number);
            $sheet->setCellValueByColumnAndRow(9, $row, $p->certificate_issue_date);
            $sheet->setCellValueByColumnAndRow(10, $row, '-');
            $sheet->setCellValueByColumnAndRow(11, $row, $p->po_number);
            $sheet->setCellValueByColumnAndRow(12, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(13, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(14, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(15, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(16, $row, $p->soa_date);
            $sheet->setCellValueByColumnAndRow(17, $row, '-');
            $sheet->setCellValueByColumnAndRow(18, $row, '-');
            $sheet->setCellValueByColumnAndRow(19, $row, '-');
            $sheet->setCellValueByColumnAndRow(20, $row, $p->soa_due_date);
            $sheet->setCellValueByColumnAndRow(21, $row, '-');
            $sheet->setCellValueByColumnAndRow(22, $row, '-');
            $sheet->setCellValueByColumnAndRow(23, $row, $p->date_collected);
            $sheet->setCellValueByColumnAndRow(24, $row, '-');
            $sheet->setCellValueByColumnAndRow(25, $row, '-');
            $sheet->setCellValueByColumnAndRow(26, $row, $p->or_number);
            $sheet->setCellValueByColumnAndRow(27, $row, $p->payment_mode);
            $sheet->setCellValueByColumnAndRow(28, $row, $p->bank);
            $sheet->setCellValueByColumnAndRow(29, $row, $p->check_number);
            $sheet->setCellValueByColumnAndRow(30, $row, '-');
            $sheet->setCellValueByColumnAndRow(31, $row, $p->amount_2307);
            $sheet->setCellValueByColumnAndRow(32, $row, '-');
            $sheet->setCellValueByColumnAndRow(33, $row, '-');
            $sheet->setCellValueByColumnAndRow(34, $row, '-');
            $sheet->setCellValueByColumnAndRow(35, $row, '-');
            $sheet->setCellValueByColumnAndRow(36, $row, '-');
            $sheet->setCellValueByColumnAndRow(37, $row, '-');
            $sheet->setCellValueByColumnAndRow(38, $row, '-');
            $sheet->setCellValueByColumnAndRow(39, $row, '-');
            $sheet->setCellValueByColumnAndRow(40, $row, $p->atc);
            $sheet->setCellValueByColumnAndRow(41, $row, $p->billing_address);
            $sheet->setCellValueByColumnAndRow(42, $row, '-');
            $sheet->setCellValueByColumnAndRow(43, $row, $p->income_payment_amount);
            $sheet->setCellValueByColumnAndRow(44, $row, '-');
            $sheet->setCellValueByColumnAndRow(45, $row, $p->tax_witheld);
            $sheet->setCellValueByColumnAndRow(46, $row, '-');
            
            // $sheet->setCellValueByColumnAndRow(4, $row, $this->getRequestDetails($p->request_details));
            
            // $sheet->getStyle('D' . $row)
            // ->getAlignment()
            // ->setWrapText(true);
        }

        $filename = date('Ymd-His') . '-soa.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/projects/') . $filename);

        return $filename;
    }

    public function exportProjectsWithCollection() {
        $projects = $this->getProjectsWithCollection();

        $columns = [
            'Quarter', 'Remarks', 'SOA', 'Event Name/Request Details', 'Company Name', 'TIN', 'Address', 'Peza Number', 
            'Date Issued', 'Remarks', 'PO (If Applicable)', 'Breakdown', 'Amount', 'Vat', 'Total', 'SOA Date', 
            'SOA Out Sign/Date', 'Date SOA Received', 'Received By', 'Due Date', 'As Of', 'Overdue', 'Collection Date', 
            'Breakdown Amount Collected', 'Amount Collected Per SOA', 'OR Number', 'Mode of Payment', 'Bank', 
            'Check Number', 'Payment Status', '2307 Amount', '2307 Status', 'Christine\'s Remarks', '2307 Amount', 
            'SOA On Hand', '2307 On Hand', 'Remarks', '2307 Received status for Gally', 
            '2307 Clearance', 'ATC Code', 'Address', 'Nature of Payment', 'Amount of Income Payment', 'Tax Rate', 'Amount Withheld', '2307 File Remarks'];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setTitle('SOA');
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('test');

        foreach($columns as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 1, $c);
        }

        foreach($projects as $idx => $p) {
            $row = $idx + 2;
            $sheet->setCellValueByColumnAndRow(1, $row, $p->quarter);
            $sheet->setCellValueByColumnAndRow(2, $row, $p->finance_remarks);
            $sheet->setCellValueByColumnAndRow(3, $row, $p->soa_number);
            $sheet->setCellValueByColumnAndRow(4, $row, $p->event_id);
            $sheet->setCellValueByColumnAndRow(5, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(6, $row, isset($p->tin) ? $p->tin : '');
            $sheet->setCellValueByColumnAndRow(7, $row, isset($p->office_address) ? $p->office_address : '');
            $sheet->setCellValueByColumnAndRow(8, $row, isset($p->certificate_number) ? $p->certificate_number : '');
            $sheet->setCellValueByColumnAndRow(9, $row, isset($p->certificate_issue_date) ? $p->certificate_issue_date : '');
            $sheet->setCellValueByColumnAndRow(10, $row, '-');
            $sheet->setCellValueByColumnAndRow(11, $row, $p->po_number);
            $sheet->setCellValueByColumnAndRow(12, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(13, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(14, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(15, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(16, $row, $p->soa_date);
            $sheet->setCellValueByColumnAndRow(17, $row, '-');
            $sheet->setCellValueByColumnAndRow(18, $row, '-');
            $sheet->setCellValueByColumnAndRow(19, $row, '-');
            $sheet->setCellValueByColumnAndRow(20, $row, $p->soa_due_date);
            $sheet->setCellValueByColumnAndRow(21, $row, '-');
            $sheet->setCellValueByColumnAndRow(22, $row, '-');
            $sheet->setCellValueByColumnAndRow(23, $row, $p->date_collected);
            $sheet->setCellValueByColumnAndRow(24, $row, '-');
            $sheet->setCellValueByColumnAndRow(25, $row, '-');
            $sheet->setCellValueByColumnAndRow(26, $row, $p->or_number);
            $sheet->setCellValueByColumnAndRow(27, $row, $p->payment_mode);
            $sheet->setCellValueByColumnAndRow(28, $row, $p->bank);
            $sheet->setCellValueByColumnAndRow(29, $row, $p->check_number);
            $sheet->setCellValueByColumnAndRow(30, $row, '-');
            $sheet->setCellValueByColumnAndRow(31, $row, $p->amount_2307);
            $sheet->setCellValueByColumnAndRow(32, $row, '-');
            $sheet->setCellValueByColumnAndRow(33, $row, '-');
            $sheet->setCellValueByColumnAndRow(34, $row, '-');
            $sheet->setCellValueByColumnAndRow(35, $row, '-');
            $sheet->setCellValueByColumnAndRow(36, $row, '-');
            $sheet->setCellValueByColumnAndRow(37, $row, '-');
            $sheet->setCellValueByColumnAndRow(38, $row, '-');
            $sheet->setCellValueByColumnAndRow(39, $row, '-');
            $sheet->setCellValueByColumnAndRow(40, $row, $p->atc);
            $sheet->setCellValueByColumnAndRow(41, $row, isset($p->billing_address) ? $p->billing_address : '');
            $sheet->setCellValueByColumnAndRow(42, $row, '-');
            $sheet->setCellValueByColumnAndRow(43, $row, isset($p->income_payment_amount) ? $p->income_payment_amount : '');
            $sheet->setCellValueByColumnAndRow(44, $row, '-');
            $sheet->setCellValueByColumnAndRow(45, $row, isset($p->tax_witheld) ? $p->tax_witheld : '');
            $sheet->setCellValueByColumnAndRow(46, $row, '-');
            
            // $sheet->setCellValueByColumnAndRow(4, $row, $this->getRequestDetails($p->request_details));
            
            // $sheet->getStyle('D' . $row)
            // ->getAlignment()
            // ->setWrapText(true);
        }

        $filename = date('Ymd-His') . '-collected.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/projects/') . $filename);

        return $filename;
    }

    public function exportAllProjects() {
        $project_status = [
            1 => 'Waiting for Activation',
            2 => 'Activated',
            3 => 'Cancelled',
            4 => 'On-Hold'
        ];
        $projects = $this->getAllProjects();

        $columns = [
            '','','','','','','','','','','','','','','','','','','','','','','','','','',
            'FCode',
            'Month',
            'Collection Date',
            'SOA Date',
            'Company',
            'TIN',
            'Project Category',
            'Generated Code',
            '',
            '',
            'Official Receipt',
            '',
            'Vatable Sales',
            'PEZA',
            '',
            '',
            'Non-Vat Sales',
            'BIR 2307'
        ];
        $columns2 = [
            'Number',
            'Company Name',
            'TIN',
            'Address',
            'Requested By',
            'Project Category',
            'Handler',
            'Quotation Number',
            'FCode',
            'Generated Code',
            'Activation Date',
            'SOA Number',
            'SOA Date',
            'SOA Status',
            'Subtotal',
            'Tax',
            'Total',
            'Due Date',
            'WTC Code',
            '2307 WT',
            'Amount Due',
            'OR Number',
            '2307 Collected',
            'Proof of non-vat',
            'Remarks',
            'System Tab','',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            'Subtotal',
            'Tax',
            'Amount',
            'OR Number',
            '',
            'PEZA Sales',
            'PEZA Number',
            'Date Released',
            '',
            'Amount',
            'Remarks/Status'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setTitle('SOA');
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('test');

        foreach($columns as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 1, $c);
        }
        foreach($columns2 as $idx => $c) {
            $sheet->setCellValueByColumnAndRow($idx + 1, 2, $c);
        }

        foreach($projects as $idx => $p) {
            $row = $idx + 3;
            $sheet->setCellValueByColumnAndRow(1, $row, $idx + 1);
            $sheet->setCellValueByColumnAndRow(2, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(3, $row, $p->tin);
            $sheet->setCellValueByColumnAndRow(4, $row, $p->office_address . ', ' . $p->office_municipality);
            $sheet->setCellValueByColumnAndRow(5, $row, $p->requested_by);
            $sheet->setCellValueByColumnAndRow(6, $row, $p->category);
            $sheet->setCellValueByColumnAndRow(7, $row, $p->handler_name);
            $sheet->setCellValueByColumnAndRow(8, $row, $p->quotation_number);
            $sheet->setCellValueByColumnAndRow(9, $row, $p->fcode);
            $sheet->setCellValueByColumnAndRow(10, $row, $p->generated_code); // 
            $sheet->setCellValueByColumnAndRow(11, $row, $p->activation_date);
            $sheet->setCellValueByColumnAndRow(12, $row, $p->soa_number);
            $sheet->setCellValueByColumnAndRow(13, $row, $p->soa_date);
            $sheet->setCellValueByColumnAndRow(14, $row, $p->soa_status);
            $sheet->setCellValueByColumnAndRow(15, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(16, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(17, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(18, $row, $p->soa_due_date);
            $sheet->setCellValueByColumnAndRow(19, $row, '');
            $sheet->setCellValueByColumnAndRow(20, $row, '');
            $sheet->setCellValueByColumnAndRow(21, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(22, $row, $p->or_number);
            $sheet->setCellValueByColumnAndRow(23, $row, '');
            $sheet->setCellValueByColumnAndRow(24, $row, '');
            $sheet->setCellValueByColumnAndRow(25, $row, $p->collection_remarks);
            $sheet->setCellValueByColumnAndRow(27, $row, $p->fcode);
            $sheet->setCellValueByColumnAndRow(28, $row, date('F-Y', strtotime($p->date_collected)));
            $sheet->setCellValueByColumnAndRow(29, $row, date('F d, Y', strtotime($p->date_collected)));
            $sheet->setCellValueByColumnAndRow(30, $row, date('F d, Y', strtotime($p->soa_date)));
            $sheet->setCellValueByColumnAndRow(31, $row, $p->company_name);
            $sheet->setCellValueByColumnAndRow(32, $row, $p->tin);
            $sheet->setCellValueByColumnAndRow(33, $row, $p->category);
            $sheet->setCellValueByColumnAndRow(34, $row, $p->generated_code);
            $sheet->setCellValueByColumnAndRow(35, $row, $p->soa_subtotal);
            $sheet->setCellValueByColumnAndRow(36, $row, $p->soa_tax);
            $sheet->setCellValueByColumnAndRow(37, $row, $p->amount_collected);
            $sheet->setCellValueByColumnAndRow(38, $row, $p->or_number);
            $sheet->setCellValueByColumnAndRow(39, $row, $p->soa_total);
            $sheet->setCellValueByColumnAndRow(40, $row, 0);
            $sheet->setCellValueByColumnAndRow(41, $row, $p->certificate_number);
            $sheet->setCellValueByColumnAndRow(42, $row, $p->certificate_number ? $p->certificate_issue_date : '');
            $sheet->setCellValueByColumnAndRow(43, $row, '');
            $sheet->setCellValueByColumnAndRow(44, $row, $p->income_payment_amount);
            $sheet->setCellValueByColumnAndRow(45, $row, $p->finance_remarks == 'null' ? '' : $p->finance_remarks);

            if($p->request_status == 2 && $p->project_status == 1) {
                $sheet->setCellValueByColumnAndRow(26, $row, 'Approved Tab');
            }
            if($p->project_status == 3) {
                $sheet->setCellValueByColumnAndRow(26, $row, 'Cancelled Tab');
            }
            elseif($p->project_status == 2 && !$p->soa_number) {
                $sheet->setCellValueByColumnAndRow(26, $row, 'Activated Tab');
            }
            elseif($p->soa_number && !$p->payment_collection_id) {
                $sheet->setCellValueByColumnAndRow(26, $row, 'SOA Created Tab');
            }
            elseif($p->payment_collection_id) {
                $sheet->setCellValueByColumnAndRow(26, $row, 'Collected Tab');
            }

            
            
            // $sheet->setCellValueByColumnAndRow(4, $row, $this->getRequestDetails($p->request_details));
            
            // $sheet->getStyle('D' . $row)
            // ->getAlignment()
            // ->setWrapText(true);
        }

        $filename = date('Ymd-His') . '-all.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/projects/') . $filename);

        return $filename;
    }
}