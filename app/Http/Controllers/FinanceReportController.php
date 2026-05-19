<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FinanceExpenseCategory;
use App\ProjectPaymentCollection;
use App\Sales;
use App\FinanceLiquidation;
use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use App\FinanceExpenseDescription;
use App\ExpenseReceipt;
use App\User;
use App\FinanceExpenseNote;
use File;
use DB;
use Auth;

class FinanceReportController extends Controller
{   
    protected function getMonthsByQuarter($quarter, $year) {
        $range = [];
        if($quarter == 'First') {
            $range = [$year . '-01-01', $year . '-03-31'];
        } elseif($quarter == 'Second') {
            $range = [$year . '-04-01', $year . '-06-30'];
        } elseif($quarter == 'Third') {
            $range = [$year . '-07-01', $year . '-09-30'];
        } elseif($quarter == 'Fourt') {
            $range = [$year . '-10-01', $year . '-12-31'];
        }

        return $range;
    }

    protected function getQuarter($month) {
        $quarter = [
            '01' => 'First',
            '02' => 'First',
            '03' => 'First',
            '04' => 'Second',
            '05' => 'Second',
            '06' => 'Second',
            '07' => 'Third',
            '08' => 'Third',
            '09' => 'Third',
            '10' => 'Fourth',
            '11' => 'Fourth',
            '12' => 'Fourth',
        ];

        return $quarter[$month];
    }

    protected function getFinanceExpenseDescriptions() {
        $desc_arr = [];
        $desc = FinanceExpenseDescription::orderBy('description','ASC')->get();

        foreach($desc as $d) {
            $desc_arr[$d->description] = $d->id;
        }

        return $desc_arr;
    }

    public function index() {
        return view('finance-reports.index');
    }

    public function getSummary() {
        $lq_month = FinanceLiquidation::where('encoding_date', 'like', date('Y-m') . '%');
        $lq_quarter = FinanceLiquidation::where('quarter', $this->getQuarter(date('m')));
        $lq_year = FinanceLiquidation::where('encoding_date',  'like', date('Y') . '%');

        $wh_month = ProjectPaymentCollection::where('date_collected', 'like', date('Y-m') . '%');
        $wh_quarter = ProjectPaymentCollection::where('quarter', $this->getQuarter(date('m')));
        $wh_year = ProjectPaymentCollection::where('date_collected', 'like', date('Y') . '%');

        //Getting Sales Report By Current Month
        $sales_month_all = Sales::where('activation_date', 'LIKE', date('Y-m') . '%')
            ->sum('total');
        $sales_month_collected = Sales::where('date_collected', 'LIKE', date('Y-m') . '%')
            ->sum('amount_collected');
        $sales_month_uncollected = $sales_month_all - $sales_month_collected;

        //Getting Sales Report By Quarter
        $quarter = $this->getQuarter(date('m'));
        $months = $this->getMonthsByQuarter($quarter, date('Y'));
        $sales_quarter_all = Sales::whereBetween('activation_date', $months)
            ->sum('total');
        $sales_quarter_collected = Sales::whereBetween('date_collected', $months)
            ->sum('amount_collected');
        $sales_quarter_uncollected = $sales_quarter_all - $sales_quarter_collected;

        //Getting Sales Report by Year
        $sales_year_all = Sales::where('activation_date', 'LIKE', date('Y') . '%')->sum('total');
        $sales_year_collected = Sales::where('date_collected', 'LIKE', date('Y') . '%')->sum('amount_collected');
        $sales_year_uncollected = $sales_year_all - $sales_year_collected;

        $notes = FinanceExpenseNote::first();
        return response()->json([
            'withholding' => [
                'month' => [
                    'amount' => $wh_month->sum('amount_collected'),
                    'tax' => $wh_month->sum('tax_witheld')
                ],
                'quarter' => [
                    'amount' => $wh_quarter->sum('amount_collected'),
                    'tax' => $wh_quarter->sum('tax_witheld')
                ],
                'year' => [
                    'amount' => $wh_year->sum('amount_collected'),
                    'tax' => $wh_year->sum('tax_witheld')
                ]
            ],
            'liquidation' => [
                'month' => $lq_month->sum('amount'),
                'quarter' => $lq_quarter->sum('amount'),
                'year' => $lq_year->sum('amount')
            ],
            'current' => [
                'month' => date('F'),
                'quarter' => $this->getQuarter(date('m')),
                'year' => date('Y')
            ],
            'sales' => [
                'month' => [
                    'all' => $sales_month_all,
                    'collected' => $sales_month_collected,
                    'uncollected' => $sales_month_uncollected
                ],
                'quarter' => [
                    'all' => $sales_quarter_all,
                    'collected' => $sales_quarter_collected,
                    'uncollected' => $sales_quarter_uncollected
                ],
                'year' => [
                    'all' => $sales_year_all,
                    'collected' => $sales_year_collected,
                    'uncollected' => $sales_year_uncollected
                ]
            ],
            'notes' => $notes

        ]);
    }

    public function saveNotes(Request $request) {
        if($request->has('id')) {
            $n = FinanceExpenseNote::find($request->id); 
        }
        else {
            $n = new FinanceExpenseNote();
        }

        $n->expense_notes = $request->expense_notes;
        $n->save();

        return response()->json($n);
    }

    public function liquidations() {
        return view('finance-reports.liquidation');
    }

    public function getLiquidationsReport(Request $request) {

        $liquidations = DB::table('finance_liquidations as l')
            ->leftJoin('finance_expense_descriptions as d', 'd.id', '=', 'l.description_id')
            ->select('l.*', 'd.description', DB::raw('DATE_FORMAT(l.encoding_date, "%b-%Y") as month_year'))
            ->orderBy('encoding_date', 'DESC');
        
        
        // $summary = FinanceLiquidation::groupBy('description_id')->select(DB::raw('SUM(amount) as total'));
        $summary = DB::table('finance_expense_descriptions as d')
            ->leftJoin('finance_liquidations as l', 'd.id', '=', 'l.description_id')
            ->select('d.id','d.description', DB::raw('SUM(l.amount) as total_amount'))
            ->groupBy('d.id');
        
        $descriptions = FinanceExpenseDescription::select('id', 'description')->orderBy('id', 'ASC');

        if($request->has('filter')) {
            if($request->filter == 'Month') {
                $month = $request->year . '-' . $request->month;

                $liquidations->where('encoding_date', 'LIKE', $month . '%');
                $summary->where('l.encoding_date', 'LIKE', $month . '%');
            }
            if($request->filter == 'Year') {
                $year = $request->year;

                $liquidations->where('encoding_date', 'LIKE', $year . '%');
                $summary->where('l.encoding_date', 'LIKE', $year . '%');
            }

            if($request->filter == 'Quarter') {
                $liquidations->where('quarter', $request->quarter);
                $summary->where('l.quarter', $request->quarter);
            }

            $liquidations->whereIn('description_id', $request->descriptions);
        }
        
        return response()->json([
            'list' => $liquidations->get(),
            'summary' => $summary->get(),
            'descriptions' =>  $descriptions->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function saveExpenseDescription(Request $request) {
        $description = new FinanceExpenseDescription();
        $description->description = $request->description;
        $description->save();

        return response()->json($description, 202);
    }
    public function deleteExpenseDescription($id) {
        $description = FinanceExpenseDescription::find($id);
        if(is_object($description)) {
            $description->delete();
        }

        return response()->json(['status' => 'success'], 202);
    }

    public function saveLiquidationsReport(Request $request) {
        $liquidation = new FinanceLiquidation();
        $liquidation->description_id = $request->description_id;
        $liquidation->company = $request->company;
        $liquidation->tin_number = $request->tin_number;
        $liquidation->address = $request->address;
        $liquidation->amount = $request->amount;
        $liquidation->or_number = $request->or_number;
        $liquidation->receipt_date = date('Y-m-d', strtotime($request->receipt_date));
        $liquidation->quarter = $request->quarter;
        $liquidation->receipt_type = $request->receipt_type;
        $liquidation->added_by = Auth::user()->id;
        $liquidation->encoding_date = date('Y-m-d');
        $liquidation->remarks = $request->remarks;
        $liquidation->encoding_date = $request->year . '-' . $request->month . '-01';
        $liquidation->save();

        return response()->json($liquidation, 201);
    }

    public function updateLiquidationsReport(Request $request) {
        $liquidation = FinanceLiquidation::find($request->id);
        $liquidation->description_id = $request->description_id;
        $liquidation->company = $request->company;  
        $liquidation->tin_number = $request->tin_number;
        $liquidation->address = $request->address;
        $liquidation->amount = $request->amount;
        $liquidation->or_number = $request->or_number;
        $liquidation->receipt_date = date('Y-m-d', strtotime($request->receipt_date));
        $liquidation->quarter = $request->quarter;
        $liquidation->receipt_type = $request->receipt_type;
        $liquidation->save();

        return response()->json($liquidation, 202);
    }

    public function deleteLiquidationsReport($id) {
        $liquidation = FinanceLiquidation::find($id);
        if(is_object($liquidation)) {
            $liquidation->delete();
        }

        return response()->json(['status' => 'success'], 201);
    }

    public function exportLiquidationsReport(Request $request) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(40);
        $sheet->getColumnDimension('G')->setWidth(40);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->setTitle('Liquidation Expenses');

        $sheet->mergeCells('A1:I2');
        $sheet->getCell('A1')->setValue("MAGNUS EVENTUS INC. LIQUIDATION EXPENSES - WITH OFFICIAL RECEIPT/SALES INVOICE\n" . $request->title);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getAlignment()->setVertical('center');
        $sheet->getStyle('A1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1')->getFont()->setBold( true );
        
        $starting_row = 3;
        $total = 0;
        foreach($request->summary as $s) {
            $s = json_decode(json_encode($s));
            $amount = isset($s->amount) ? $s->amount : 0;
            $sheet->getCell('G' . $starting_row)->setValue($s->description);
            $sheet->getCell('H' . $starting_row)->setValue($amount);
            $total += $amount;
            $starting_row += 1;
        }
        //Total of the summary
        $sheet->getCell('G' . $starting_row)->setValue('Total');
        $sheet->getCell('H' . $starting_row)->setValue($total);
        $total_row =  $sheet->getStyle('G' . $starting_row . ':H' . $starting_row);
        $total_row->getFont()->setBold( true );
        $total_row->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('cccccc');

        //For adding space before the table records
        $starting_row += 2; 

        //Setting the column headers
        $column_row =  $sheet->getStyle('A' . $starting_row . ':I' . $starting_row);
        $column_row->getFont()->setBold( true );
        $column_row->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()
        ->setARGB('cccccc');
        $sheet->setCellValueByColumnAndRow(1, $starting_row, 'Month');
        $sheet->setCellValueByColumnAndRow(2, $starting_row, 'Number');
        $sheet->setCellValueByColumnAndRow(3, $starting_row, 'Date');
        $sheet->setCellValueByColumnAndRow(4, $starting_row, 'Receipt Issuer');
        $sheet->setCellValueByColumnAndRow(5, $starting_row, 'TIN Number');
        $sheet->setCellValueByColumnAndRow(6, $starting_row, 'Address');
        $sheet->setCellValueByColumnAndRow(7, $starting_row, 'Description');
        $sheet->setCellValueByColumnAndRow(8, $starting_row, 'Amount');
        $sheet->setCellValueByColumnAndRow(9, $starting_row, 'Receipt Number');
        $sheet->setCellValueByColumnAndRow(10, $starting_row, 'Receipt Type');

        $table_row = $starting_row;

        $starting_row += 1; //For adding space
        foreach($request->records as $idx => $r) {
            $r = json_decode(json_encode($r));
            $sheet->setCellValueByColumnAndRow(1, $starting_row, $r->month_year);
            $sheet->setCellValueByColumnAndRow(2, $starting_row, $idx + 1);
            $sheet->setCellValueByColumnAndRow(3, $starting_row, date('M d, Y', strtotime($r->receipt_date)));
            $sheet->setCellValueByColumnAndRow(4, $starting_row, $r->company);
            $sheet->setCellValueByColumnAndRow(5, $starting_row, $r->tin_number);
            $sheet->setCellValueByColumnAndRow(6, $starting_row, $r->address);
            $sheet->setCellValueByColumnAndRow(7, $starting_row, $r->description);
            $sheet->setCellValueByColumnAndRow(8, $starting_row, $r->amount);
            $sheet->setCellValueByColumnAndRow(9, $starting_row, $r->or_number);
            $sheet->setCellValueByColumnAndRow(10, $starting_row, $r->receipt_type);
            $starting_row += 1;
        }

        $sheet->getStyle('A'. $table_row .':I' . $starting_row)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('000'));

        $filename = date('Ymd-His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/liquidation/export/') . $filename);

        return response()->json(['filename' => $filename], 200);
    }

    public function importLiquidationsReport(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = date('Ymd-His') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads/excel/liquidation/import'), $filename);


            $spreadsheet = IOFactory::load(public_path('/uploads/excel/liquidation/import/' . $filename));
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $expense_descriptions = $this->getFinanceExpenseDescriptions();
            $recorded_values = [];
            foreach($rows as $idx => $r) {
                if($idx > 0) {
                    if($r[0]) {
                        $month_year = explode('-', $r[0]);
                        if(count($month_year) == 2) {
                            $month = $month_year[0];
                            $year = $month_year[1];
                            $encoding_date = '01-' . $month . '-' . $year;
                        }
                        else {
                            continue;
                        }
                    }

                    $liquidation = new FinanceLiquidation();
                    $liquidation->description_id = (int) preg_replace('/\s+/u', '', $r[6]);
                    $liquidation->company = $r[3];
                    $liquidation->tin_number = $r[4];
                    $liquidation->address = $r[5];
                    $liquidation->amount = trim(str_replace(',', '', $r[8]));
                    $liquidation->or_number = $r[9];
                    $liquidation->receipt_date = $r[2] ? date('Y-m-d', strtotime($r[2])) : '';
                    $liquidation->receipt_type = isset($r[10]) ? $r[10] : 'Official Receipt';
                    $liquidation->quarter = $r[2] ? $this->getQuarter(date('m', strtotime($r[2]))) : '';
                    $liquidation->encoding_date = date('Y-m-d', strtotime($encoding_date));
                    $liquidation->save();
                    
                    $recorded_values[] = $liquidation->id;
                }
            }

            return response()->json(['status' => 'success', 'message' => 'Record has been uploaded', 'data' => $recorded_values], 202);
        }
        else {
            return response()->json(['status' => 'failed', 'message' => 'Excel File is Required'], 403);
        }
    }

    public function getWithHoldingTaxReport() {
        $collections = DB::table('project_payment_collections as pc')
            ->leftJoin('company_projects as p', 'p.id', '=', 'pc.project_id')
            ->leftJoin('companies as c', 'c.id','=', 'p.company_id')
            ->select('pc.*', 'c.company_name', 'c.tin', 'c.office_address');
    }

    public function getLiquidationReceipts($year) {
        $receipts = ExpenseReceipt::where('year', $year)->orderBy('created_at', 'ASC')->select('*', DB::raw('DATE_FORMAT(created_at, "%m/%d/%y %h:%i%p") as date_uploaded'));

        return response()->json($receipts->get());
    }

    public function saveReceipt($year, Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = strtolower($file->getClientOriginalName());
            if($request->has('id')) {
                $receipt = ExpenseReceipt::find($request->id);
                
            }
            else {
                $receipt = new ExpenseReceipt();
            }

            $receipt->file_name = $filename;
            $receipt->year = $year;
            $receipt->save();

            $file->move(public_path('/uploads/liquidations/' . $year), $filename);

            $receipts = ExpenseReceipt::orderBy('created_at', 'ASC')
                ->where('year', $year)
                ->select('*', DB::raw('DATE_FORMAT(created_at, "%m/%d/%y %h:%i%p") as date_uploaded'));
            
            return response()->json($receipts->get(), 201);
        }
        
        return response()->json(['message' => 'No file has been selected'], 401);
    }

    public function deleteReceipt($year, $id) {
        $receipt = ExpenseReceipt::find($id);

        File::delete(public_path('/uploads/liquidations/' . $receipt->year . '/' . $receipt->file_name));
        $receipt->delete();

        return response()->json(['message'], 202);
    }

    public function salesReport() {
        return view('finance-reports.sales');
    }

    public function getSalesReport(Request $request) {
        if($request->filter_by == 'Month') {
            $month = $request->year . '-' . $request->month;
            $collected = Sales::orderBy('date_collected', 'DESC')
                ->where('project_status', 2)
                ->where('date_collected', 'LIKE', $month . '%')
                ->where('fcode', $request->fcode);
            $uncollected = Sales::select('*', DB::raw('DATE_FORMAT(activation_date, "%M-%Y") as activation_month'))
                ->orderBy('date_collected', 'DESC')
                ->where('project_status', 2)
                ->where('date_collected', null)->where('activation_date', 'LIKE', $month . '%')
                ->where('fcode', $request->fcode);

            $response = [
                'collected' => $collected->get(), 
                'uncollected' => $uncollected->get(),
            ];
        }
        elseif($request->filter_by == 'Quarter') {
            $range = $this->getMonthsByQuarter($request->quarter, $request->year);
            $collected = Sales::orderBy('date_collected', 'DESC')->where('project_status', 2)->whereBetween('date_collected', $range)->where('fcode', $request->fcode);
            $uncollected = Sales::select('*', DB::raw('DATE_FORMAT(activation_date, "%M-%Y") as activation_month'))
                ->orderBy('date_collected', 'DESC')
                ->where('project_status', 2)
                ->where('date_collected', null)->whereBetween('activation_date', $range)
                ->where('fcode', $request->fcode);

            $response = [
                'collected' => $collected->get(), 
                'uncollected' => $uncollected->get(),
            ];
        }
        elseif($request->filter_by == 'Year') {
            $collected = Sales::orderBy('date_collected', 'DESC')->where('project_status', 2)->where('date_collected', 'LIKE', $request->year . '%');
            $uncollected = Sales::select('*', DB::raw('DATE_FORMAT(activation_date, "%M-%Y") as activation_month'))
                ->orderBy('date_collected', 'DESC')
                ->where('project_status', 2)
                ->where('date_collected', null)->where('activation_date', 'LIKE', $request->year . '%')
                ->where('fcode', $request->fcode);

            $response = [
                'collected' => $collected->get(), 
                'uncollected' => $uncollected->get(),
            ];
        }

            
        return response()->json($response, 200);
    }

    public function getHandlerSalesReport(Request $request) {
        $overall_sales = 0;
        $overall_collection = 0;
        $overall_balance = 0;
        $overall_tax_witheld = 0;
        $handlers = [];
        $users = User::where('account_type', 'handler')->orWhere('account_type', 'admin')->select('id', 'name');
        foreach($users->get() as $u) {
            $total_sales = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 'p.id', '=', 's.project_id')
                ->where('p.handler_id', $u->id)
                ->where('p.project_status', 2);
            $projects_collected = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.handler_id', $u->id)
                ->where('p.project_status', 2);
            if($request->has('filter_by')) {
                if($request->filter_by == 'Month') {
                    $month = $request->year . '-' . $request->month;
                    $projects_collected->where('c.date_collected', 'LIKE', $month . '%');
                    $total_sales->where('p.activation_date', 'LIKE', $month . '%');
                }
                elseif($request->filter_by == 'Quarter') {
                    $range = $this->getMonthsByQuarter($request->quarter, $request->year);
                    $projects_collected->whereBetween('c.date_collected', $range);
                    $total_sales->whereBetween('p.activation_date', $range);
                }
                elseif($request->filter_by == 'Year') {
                    $projects_collected->where('c.date_collected', 'LIKE', $request->year . '%');
                    $total_sales->where('p.activation_date', 'LIKE', $request->year . '%');
                }
            }

            //Get the handler sales
            $total_amount = $total_sales->sum('s.total');
            $collected_amount =  $projects_collected->sum('c.amount_collected');
            $uncollected_amount = $total_amount - $collected_amount;
            $tax_witheld = $projects_collected->sum('c.tax_witheld');
            $handlers[] = [
                'name' => $u->name,
                'total_sales' => $total_amount,
                'collected' => $collected_amount,
                'tax_witheld' => $tax_witheld,
                'uncollected' => $uncollected_amount
            ];

            //Increment the total Sales Summary
            $overall_sales += $total_amount;
            $overall_collection += $collected_amount;
            $overall_tax_witheld += $tax_witheld;
        }

        $response = [
            'summary' => [
                'total_sales' => $overall_sales,
                'total_collection' => $overall_collection,
                'total_tax' => $overall_tax_witheld,
                'total_balance' => $overall_sales - $overall_collection
            ],
            'handlers' => $handlers
        ];

        return response()->json($response);
    }

    public function getDetailedSummary (Request $request) {
        if($request->filter_by == 'Month') {
            //Query for counting the SOA Summary
            $month = $request->year . '-' . $request->month;
            $soa = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.activation_date', 'LIKE', $month . '%');
            
            $soa_or = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->where('p.activation_date', 'LIKE', $month . '%');

            $soa_ar = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->where('p.activation_date', 'LIKE', $month . '%');

            //Query for counting the Collection Summary
            $collected = ProjectPaymentCollection::where('date_collected', 'LIKE', $month . '%');
            $collected_qty = $collected->count();
            $collected_amount = $collected->sum('amount_collected');
            $tax_witheld = $collected->sum('tax_witheld');

            $collected_or = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->where('c.date_collected', 'LIKE', $month . '%');

            
            $collected_ar = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->where('c.date_collected', 'LIKE', $month . '%');
            
            //Query for Overdue
            $overdue = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 'p.id', '=', 's.project_id')
                ->leftJoin('project_payment_collections as c', 'c.project_id', '=', 'p.id')
                ->where('s.soa_due_date', '<=', date('Y-m-d'))
                ->whereNull('c.amount_collected');

            
            return response()->json([
                'soa' => [
                    'soa_qty' => $soa->count(),
                    'soa_amount' => $soa->sum('s.total'),
                    'collected_qty' => $collected_qty,
                    'collected_amount' => $collected_amount,
                ],
                'or' => [
                    'total_qty' => $soa_or->count(), 
                    'total_amount' => $soa_or->sum('s.total'), 
                    'collected_qty' => $collected_or->count(),
                    'collected_amount' => $collected_or->sum('c.amount_collected'),
                ],
                'ar' => [
                    'total_qty' => $soa_ar->count(),
                    'total_amount' => $soa_ar->sum('s.total'),
                    'collected_qty' => $collected_ar->count(),
                    'collected_amount' => $collected_ar->sum('c.amount_collected')
                ],
                'tax_withheld' => $tax_witheld,
                'overdue' => [
                    'qty' => $overdue->count(),
                    'amount' => $overdue->sum('s.total')
                ]
                
            ], 200);
            
        } elseif($request->filter_by == 'Quarter') {
            //Query for counting the SOA Summary
            $months = $this->getMonthsByQuarter($request->quarter, $request->year);
            $soa = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->whereBetween('p.activation_date', $months);
            
            $soa_or = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->whereBetween('p.activation_date', $months);

            $soa_ar = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->whereBetween('p.activation_date', $months);

            //Query for counting the Collection Summary
            $collected = ProjectPaymentCollection::whereBetween('date_collected', $months);
            $collected_qty = $collected->count();
            $collected_amount = $collected->sum('amount_collected');
            $tax_witheld = $collected->sum('tax_witheld');

            $collected_or = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->whereBetween('c.date_collected', $months);

            
            $collected_ar = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->whereBetween('c.date_collected', $months);
            
            //Query for Overdue
            $overdue = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 'p.id', '=', 's.project_id')
                ->leftJoin('project_payment_collections as c', 'c.project_id', '=', 'p.id')
                ->where('s.soa_due_date', '<=', date('Y-m-d'))
                ->whereBetween('c.date_collected', $months);

            
            return response()->json([
                'soa' => [
                    'soa_qty' => $soa->count(),
                    'soa_amount' => $soa->sum('s.total'),
                    'collected_qty' => $collected_qty,
                    'collected_amount' => $collected_amount,
                ],
                'or' => [
                    'total_qty' => $soa_or->count(), 
                    'total_amount' => $soa_or->sum('s.total'), 
                    'collected_qty' => $collected_or->count(),
                    'collected_amount' => $collected_or->sum('c.amount_collected'),
                ],
                'ar' => [
                    'total_qty' => $soa_ar->count(),
                    'total_amount' => $soa_ar->sum('s.total'),
                    'collected_qty' => $collected_ar->count(),
                    'collected_amount' => $collected_ar->sum('c.amount_collected')
                ],
                'tax_withheld' => $tax_witheld,
                'overdue' => [
                    'qty' => $overdue->count(),
                    'amount' => $overdue->sum('s.total')
                ]
                
            ], 200);

        } elseif($request->filter_by == 'Year') {
            //Query for counting the SOA Summary
            $months = [
                $request->year . '-01-01',
                $request->year . '-12-31',
            ];
            $soa = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->whereBetween('p.activation_date', $months);
            
            $soa_or = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->whereBetween('p.activation_date', $months);

            $soa_ar = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 's.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->whereBetween('p.activation_date', $months);

            //Query for counting the Collection Summary
            $collected = ProjectPaymentCollection::whereBetween('date_collected', $months);
            $collected_qty = $collected->count();
            $collected_amount = $collected->sum('amount_collected');
            $tax_witheld = $collected->sum('tax_witheld');

            $collected_or = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'O')
                ->whereBetween('c.date_collected', $months);

            
            $collected_ar = DB::table('project_payment_collections as c')
                ->leftJoin('company_projects as p', 'c.project_id', '=', 'p.id')
                ->where('p.fcode', 'A')
                ->whereBetween('c.date_collected', $months);
            
            //Query for Overdue
            $overdue = DB::table('company_project_soa as s')
                ->leftJoin('company_projects as p', 'p.id', '=', 's.project_id')
                ->leftJoin('project_payment_collections as c', 'c.project_id', '=', 'p.id')
                ->where('s.soa_due_date', '<=', date('Y-m-d'))
                ->whereBetween('c.date_collected', $months);

            
            return response()->json([
                'soa' => [
                    'soa_qty' => $soa->count(),
                    'soa_amount' => $soa->sum('s.total'),
                    'collected_qty' => $collected_qty,
                    'collected_amount' => $collected_amount,
                ],
                'or' => [
                    'total_qty' => $soa_or->count(), 
                    'total_amount' => $soa_or->sum('s.total'), 
                    'collected_qty' => $collected_or->count(),
                    'collected_amount' => $collected_or->sum('c.amount_collected'),
                ],
                'ar' => [
                    'total_qty' => $soa_ar->count(),
                    'total_amount' => $soa_ar->sum('s.total'),
                    'collected_qty' => $collected_ar->count(),
                    'collected_amount' => $collected_ar->sum('c.amount_collected')
                ],
                'tax_withheld' => $tax_witheld,
                'overdue' => [
                    'qty' => $overdue->count(),
                    'amount' => $overdue->sum('s.total')
                ]
                
            ], 200);
        }
    }

    public function exportSalesReport(Request $request) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->mergeCells('N1:P1');
        $sheet->mergeCells('K1:L1');
        $sheet->mergeCells('R1:S1');

        $header_row = $sheet->getStyle('A1:S1');
        $header_row->getFont()->setBold( true );
        $header_row->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('3c8dbc');
        $header_row->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('3c8dbc'));

        $subheader_row = $sheet->getStyle('A2:S2');
        $subheader_row->getFont()->setBold( true );
        $subheader_row->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('d2d6de');
        $subheader_row->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('d2d6de'));

        $sheet->getColumnDimension('A')->setWidth(10);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(20);
        $sheet->getColumnDimension('K')->setWidth(20);
        $sheet->getColumnDimension('L')->setWidth(20);
        $sheet->getColumnDimension('M')->setWidth(20);
        $sheet->getColumnDimension('N')->setWidth(20);
        $sheet->getColumnDimension('O')->setWidth(20);
        $sheet->getColumnDimension('P')->setWidth(20);
        $sheet->getColumnDimension('Q')->setWidth(20);
        $sheet->getColumnDimension('R')->setWidth(20);
        $sheet->getColumnDimension('S')->setWidth(20);

        $sheet->setCellValue('A1', 'FCode');
        $sheet->setCellValue('B1', 'Month');
        $sheet->setCellValue('C1', 'Collection Date');
        $sheet->setCellValue('D1', 'SOA Date');
        $sheet->setCellValue('E1', 'Company');
        $sheet->setCellValue('F1', 'TIN');
        $sheet->setCellValue('G1', 'Project Category');
        $sheet->setCellValue('H1', 'Generated Code');
        $sheet->setCellValue('K1', 'Official Receipt');
        $sheet->setCellValue('M1', 'Vatable Sales');
        $sheet->setCellValue('N1', 'PEZA');
        $sheet->setCellValue('Q1', 'Non-Vat Sales');
        $sheet->setCellValue('R1', 'BIR 2307');

        $sheet->setCellValue('I2', 'Subtotal');
        $sheet->setCellValue('J2', 'Tax');
        $sheet->setCellValue('K2', 'Amount');
        $sheet->setCellValue('L2', 'OR Number');
        $sheet->setCellValue('N2', 'PEZA Sales');
        $sheet->setCellValue('O2', 'PEZA Number');
        $sheet->setCellValue('P2', 'Date Released');
        $sheet->setCellValue('R2', 'Amount');
        $sheet->setCellValue('S2', 'Remarks/Status');

        $data = json_decode(json_encode($request->sales));
        foreach($data as $idx => $s) {
            $starting_row = $idx + 3;
            $sheet->setCellValueByColumnAndRow(1, $starting_row, $s->fcode);
            $sheet->setCellValueByColumnAndRow(2, $starting_row, ($s->date_collected ? $s->collection_month : $s->activation_month));
            $sheet->setCellValueByColumnAndRow(3, $starting_row, ($s->date_collected ? date('M d, Y', strtotime($s->date_collected)) : ''));
            $sheet->setCellValueByColumnAndRow(4, $starting_row, ($s->soa_date ? date('M d, Y', strtotime($s->soa_date)) : ''));
            $sheet->setCellValueByColumnAndRow(5, $starting_row, $s->company_name);
            $sheet->setCellValueByColumnAndRow(6, $starting_row, $s->tin);
            $sheet->setCellValueByColumnAndRow(7, $starting_row, $s->category);
            $sheet->setCellValueByColumnAndRow(8, $starting_row, $s->generated_code);
            $sheet->setCellValueByColumnAndRow(9, $starting_row, $s->subtotal);
            $sheet->setCellValueByColumnAndRow(10, $starting_row, $s->tax);
            $sheet->setCellValueByColumnAndRow(11, $starting_row, $s->amount_collected);
            $sheet->setCellValueByColumnAndRow(12, $starting_row, $s->or_number);
            $sheet->setCellValueByColumnAndRow(13, $starting_row, ($s->tax_type == 1 ? $s->total : ''));
            $sheet->setCellValueByColumnAndRow(14, $starting_row, 0);
            $sheet->setCellValueByColumnAndRow(15, $starting_row, $s->certificate_number);
            $sheet->setCellValueByColumnAndRow(16, $starting_row, $s->certificate_issue_date);
            $sheet->setCellValueByColumnAndRow(17, $starting_row, ($s->tax_type == 2 ? $s->total : ''));
            $sheet->setCellValueByColumnAndRow(18, $starting_row, $s->tax_witheld);
            $sheet->setCellValueByColumnAndRow(19, $starting_row, $s->finance_remarks);
        }

        $filename = date('Ymd-His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path('/uploads/excel/sales/export/') . $filename);

        return response()->json(['filename' => $filename], 200);
    }
    
}
