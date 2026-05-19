<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use DB;
use App\User;
use App\Applicant;
use App\CompanyTemp;
use App\Company;
use App\CompanyDocument;
use App\DirectorySummary;
use App\PaymentCollection;
use App\HandlerTransaction;
use App\FinanceTransaction;
use App\PODetails;
use App\City;
use App\Province;
use App\Country;
use App\CompanyIndustry;
use App\Models\Company as ModelsCompany;
use App\Services\GoogleDriveService;
use Auth;


class CompanyController extends Controller

{

    protected $host;


    public function __construct() {

        $this->host = env('HOST');
    }



    public function getAddressList() {

        $industries = CompanyIndustry::orderBy('id', 'ASC');
        $cities = City::orderBy('city_name', 'ASC')->select('city_name');
        $provinces = Province::orderBy('province_name', 'ASC')->select('province_name');
        $countries = Country::orderBy('country_name', 'ASC')->select('country_name', 'country_code');


        return response()->json(

            [

                'industries' => $industries->get(),

                'cities' => $cities->get(), 

                'provinces' => $provinces->get(), 

                'countries' => $countries->get()

            ]

        );
    }



    public function index() {

        if(Auth::user()->account_type == 'company') {

            return redirect('/client-company');
        }

    	return view('company.index');
    }



    public function add() {

    	return view('company.add');
    }



    public function edit() {

        return view('company.edit');
    }



    public function getCompanyList() {

        // $companies = Company::orderBy('company_name', 'ASC')->where('is_operating', 1);
        $companies = DB::table('companies as c')

            ->select('*', DB::raw('(select count(id) from users where status="Active" and company_id=c.id) as active_users'))

            ->orderBy('c.created_at', 'DESC');
        $response = [

            'status' => 'success',

            'message' => 'Companies has been loaded',

            'data' => $companies->get()

        ];
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }



    public function exportCompanyUsers() {
        $companies = DB::table('companies as c')
            ->join('company_directory_summaries as s', 's.company_id', '=', 'c.id')
            ->selectRaw('c.id, c.company_name, c.office_address, c.office_municipality, c.office_province, c.office_country, s.contact_person, s.primary_email, s.personal_mobile, s.company_mobile');

        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=companies.csv');

        $fp = fopen('php://output', 'w');
        $headers = ['Company', 'Company Address' ,'Name', 'Email', 'Contact Number', 'Company Mobile'];
        fputcsv($fp, $headers);

        foreach ($companies->get() as $c) {
            $row = [
                $c->company_name,
                $c->office_address . ', ' . $c->office_municipality . ', ' . $c->office_province . ', ' . $c->office_country,
                $c->contact_person,
                $c->primary_email,
                $c->personal_mobile,
                $c->company_mobile
            ];
            fputcsv($fp, $row);
        }
    }


    public function save(Request $request) {

        if($request->has('id')) {

            $company = Company::find($request->id);
            $company->company_name = $request->company_name;
            $company->contact_numbers = $request->contact_numbers ? $request->contact_numbers : '';
            $company->company_email = $request->company_email ? $request->company_email : '';
            $company->office_address = $request->office_address;
            $company->office_municipality = $request->office_municipality;
            $company->office_province = $request->office_province;
            $company->office_country = $request->office_country;
            $company->company_profile = $request->company_profile;
            $company->website = $request->website;
            $company->special_instruction = $request->special_instruction ? $request->special_instruction : '';
            $company->social_media_page = $request->social_media_page;
            $company->industry_id = $request->industry_id;
            $company->other_industry = $request->industry_id == 35 ? $request->other_industry : null;
            $company->save();


            if($request->hasFile('logo')) {

                $logo = $request->file('logo');
                $file_name = strtolower(base64_encode($company->company_name)) . '.' . strtolower($logo->getClientOriginalExtension());
                $logo->move(public_path('/uploads/companies/' . $company->id), $file_name);
    

                $company = Company::find($company->id);
                $company->logo = $file_name;
                $company->save();
            }



            return response()->json($company, 202, [], JSON_NUMERIC_CHECK);
        }

        else {

            $company = new Company();
            $company->company_name = $request->company_name;
            $company->contact_numbers = $request->contact_numbers ? $request->contact_numbers : null;
            $company->company_email = $request->company_email ? $request->company_email : null;
            $company->office_address = $request->office_address ? $request->office_address : null;
            $company->office_municipality = $request->office_municipality;
            $company->office_province = $request->office_province;
            $company->office_country = $request->office_country;
            $company->company_profile = $request->company_profile;
            // $company->tin = $request->tin;
            // $company->tax_type = $request->tax_type;
            // $company->non_vat_type = $request->non_vat_type;
            // $company->certificate_number = $request->certificate_number;
            // $company->certificate_issue_date = date('Y-m-d', strtotime($request->certificate_issue_date));
            // $company->certificate_exp_date = date('Y-m-d', strtotime($request->certificate_exp_date));
            $company->website = $request->website;
            $company->special_instruction = $request->special_instruction;
            $company->social_media_page = $request->social_media_page;
            $company->logo = '';
            $company->industry_id = $request->industry_id;
            $company->other_industry = $request->industry_id == 35 ? $request->other_industry : null;
            $company->add_by = Auth::user()->name;
            $company->save();


            if($request->hasFile('logo')) {

                $logo = $request->file('logo');
                $file_name = strtolower(base64_encode($company->company_name)) . '.' . strtolower($logo->getClientOriginalExtension());
                $logo->move(public_path('/uploads/companies/' . $company->id), $file_name);
    

                $company = Company::find($company->id);
                $company->logo = $file_name;
                $company->save();
            }



            return response()->json($company, 202, [], JSON_NUMERIC_CHECK);
        }

    }



    public function deleteCompany($id) {

        $company = Company::find($id);
        if(is_object($company)) {

            $company->delete();
        }



        return response()->json([

            'status' => 'success'

        ], 202);
    }



    public function view() {

        if(Auth::user()->account_type == 'admin' ||  Auth::user()->account_type == 'handler') {

            return view('company.details');	

        }

        elseif(Auth::user()->account_type == 'company') {

            return redirect('/client-company');
        }

        else {

            return view('company.readonly.details');	

        }

    }


    //For API Calls
    public function saveBillingDetails(Request $request) {

        $company = Company::find($request->id);
        $company->tin = $request->tin;
        $company->tax_type = $request->tax_type;
        $company->will_deduct = $request->will_deduct;
        $company->required_po = $request->required_po;
        $company->payment_mode = $request->payment_mode;
        $company->billing_delivery = $request->billing_delivery;
        $company->non_vat_type = $request->non_vat_type;
        $company->certificate_number = $request->certificate_number;
        $company->certificate_issue_date = date('Y-m-d', strtotime($request->certificate_issue_date));
        $company->certificate_exp_date = $request->certificate_exp_date ? date('Y-m-d', strtotime($request->certificate_exp_date)) : null;
        $company->save();


        return response()->json($company);
    }

    public function saveCompanyDocument(Request $request) {

        if($request->hasFile('file')) {

            $file = $request->file('file');
            $document = new CompanyDocument();
            $document->company_id = $request->company_id;
            $document->doc_type = $request->doc_type;
            $document->remarks = $request->remarks;
            $document->file_name = $file->getClientOriginalName();
            $document->uploaded_by = Auth::user()->name;
            $document->save();


            $file->move(public_path('/uploads/company-documents/' . $document->company_id), $document->file_name);


            return response()->json(['status' => 'success', 'message' => 'Document has been uploaded.','data' => $document]);
        }

        return response()->json(['status' => 'failed', 'message' => 'Document file is required.']);
    }



    public function deleteCompanyDocument($id) {

        $document = CompanyDocument::find($id);
        File::delete(public_path('/uploads/company-documents/' . $document->company_id . '/' . $document->file_name));
        $document->delete();


        return response()->json(['status' => 'success', 'message' => 'Document has been deleted.', 'data' => []]);
    }



    public function saveUser(Request $request) {

        $user_exist = User::where('email', $request->email)->count();
        if($user_exist) {

            $response = [

                'status' => 'failed',

                'message' => 'Email already exists.'

            ];
        }

        else {

            $user = new User();
            $user->company_id = $request->company_id;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->status = 'Not-Active';
            $user->account_type = 'company';
            $user->save();


            $email_body = view('mail.user', ['user' => $user, 'host' => $this->host])->render();
            $mail = new MailController();
            $mail->send($user->email, 'Magnus Job Fair - Account Activation', $email_body);


            $response = [

                'status' => 'success',

                'message' => 'User has been added',

                'data' => $user

            ];
        }

        



        return response()->json($response);
    }



    public function updateUser(Request $request) {

        $user = User::find($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();


        $response = [

            'status' => 'success',

            'message' => 'User has been added',

            'data' => $user

        ];


        return response()->json($response);
    }



    public function deleteUser($id) {

        $user = User::find($id);
        if(is_object($user)) {

            $user->delete();
        }



        return response()->json(['status' => 'success', 'message' => 'User has been deleted']);
    }



    public function resetPassword($id, Request $request) {

        $user = user::find($id);
        $email_body = view('mail.user-password-reset', ['user' => $user, 'host' => $this->host])->render();
        $mail = new MailController();
        $mail_response = $mail->send($user->email, 'Magnus Job Fair - Password Reset', $email_body);


        $response = [
            'status' => 'success',
            'message' => 'Link has been sent',
            'data' => $mail_response
        ];

        return response()->json($response);
    }



    public function saveDirectory(Request $request) {

        $checkUser = User::where('email', $request->primary_email)->count();


        if($checkUser) {

            $response = [

                'status' => 'failed',

                'message' => 'Email has already been registered.',

            ];


            return response()->json($response, 403);
        }



        $user = new User();
        $user->company_id = $request->company_id;
        $user->name = $request->contact_person;
        $user->email = $request->primary_email;
        $user->contact_no = $request->personal_mobile;
        $user->account_type = 'company';
        $user->status = 'Not-Active';
        $user->registration_type = 'magnus';
        $user->save();


        $directory = new DirectorySummary();
        $directory->company_id = $request->company_id;
        $directory->user_id = $user->id;
        $directory->contact_person = $request->contact_person;
        $directory->personal_mobile = $request->personal_mobile;
        $directory->department = $request->department;
        $directory->position = $request->position;
        $directory->branch_address = $request->branch_address;
        $directory->primary_email = $request->primary_email;
        $directory->secondary_email = $request->secondary_email;
        $directory->company_mobile = $request->company_mobile;
        $directory->landline =  $request->landline ;
        $directory->ext = $request->ext;
        $directory->call_time = $request->call_time;
        $directory->remarks = $request->remarks;
        $directory->save();


        $email_body = view('mail.user', ['user' => $user, 'host' => $this->host])->render();
        $mail = new MailController();
        $mail->send($user->email, 'Magnus Job Fair - Account Activation', $email_body);


        $response = [

            'status' => 'success',

            'message' => 'Directory Summary has been added',

            'data' => $directory

        ];


        return response()->json($response);
    }



    public function updateDirectory(Request $request) {

        $directory = DirectorySummary::find($request->id);
        $directory->company_id = $request->company_id;
        $directory->contact_person = $request->contact_person;
        $directory->personal_mobile = $request->personal_mobile;
        $directory->department = $request->department;
        $directory->position = $request->position;
        $directory->branch_address = $request->branch_address;
        $directory->secondary_email = $request->secondary_email;
        $directory->company_mobile = $request->company_mobile;
        $directory->landline =  $request->landline ;
        $directory->ext = $request->ext;
        $directory->call_time = $request->call_time;
        $directory->remarks = $request->remarks;


        if(!$directory->user_id) {

            $user = new User();
            $user->name = $directory->contact_person;
            $user->company_id = $request->company_id;
            $user->email = $directory->primary_email;
            $user->contact_no = $directory->personal_mobile;
            $user->account_type = 'company';
            $user->status = 'Not-Active';
            $user->registration_type = 'magnus';
            $user->save();


            $directory->user_id = $user->id;
        }



        $directory->save();


        $response = [

            'status' => 'success',

            'message' => 'Directory Summary has been updated',

            'data' => $directory

        ];


        return response()->json($response);
    }



    public function deleteDirectory($id) {

        $directory = DirectorySummary::find($id);
        $user = User::find($directory->user_id);


        if(is_object($user)) {

            $user->delete();
        }

        

        if(is_object($directory)) {

            $directory->delete();
        }



        $response = [

            'status' => 'success',

            'message' => 'Directory Summary has been deleted',

        ];


        return response()->json($response);
    }



    public function deactivateDirectory($id) {

        if(Auth::user()->account_type == 'admin') {

            $user = User::find($id);
            $user->status = 'Deactivated';
            $user->save();
        }



        $response = [

            'status' => 'success',

            'message' => 'User account has been deactivated.',

        ];


        return response()->json($response);
    }





    public function getCollectionDetails($id, Request $request) {

        $paymentCollections = PaymentCollection::where('company_id', $id);
        if($request->has('billed_to')) {

            $paymentCollections->where('billed_to' , $request->billed_to);
        }



        if($request->has('billing')) {

            $paymentCollections->where('billing' , $request->billing);
        }



        if($request->has('payment_collection')) {

            $paymentCollections->where('payment_collection' , $request->payment_collection);
        }



        if($request->has('retrieval')) {

            $paymentCollections->where('retrieval' , $request->retrieval);
        }



        return response()->json($paymentCollections->get());
    }





    public function saveCollectionDetails(Request $request) {

        if(Auth::user()->account_type == 'company') {

            $company_id = Auth::user()->company_id;
        } else {

            $company_id = $request->company_id;
        }

        

        $paymentCollection = new PaymentCollection();
        $paymentCollection->company_id = $company_id;
        $paymentCollection->contact_person = $request->contact_person;
        $paymentCollection->position = $request->position;
        $paymentCollection->department = $request->department;
        $paymentCollection->billing_address = $request->billing_address;
        $paymentCollection->primary_email = $request->primary_email;
        $paymentCollection->secondary_email = $request->secondary_email;
        $paymentCollection->personal_mobile = $request->personal_mobile;
        $paymentCollection->company_mobile = $request->company_mobile;
        $paymentCollection->landline = $request->landline;
        $paymentCollection->collection_info = $request->collection_info;
        $paymentCollection->collection_address = $request->collection_address;
        $paymentCollection->collection_schedule = $request->collection_schedule;
        $paymentCollection->remarks = $request->remarks;
        $paymentCollection->special_instruction = $request->special_instruction;
        $paymentCollection->billed_to = $request->billed_to;
        $paymentCollection->billing = $request->billing;
        $paymentCollection->payment_collection = $request->payment_collection;
        $paymentCollection->retrieval = $request->retrieval;
        $paymentCollection->ext = $request->ext;
        $paymentCollection->save();




        $response = [

            'status' => 'success',

            'message' => 'Collection Contact Details has been added',

            'data' => $paymentCollection

        ];


        return response()->json($response);


    }



    public function updateCollectionDetails(Request $request) {

        if(Auth::user()->account_type == 'company') {

            $company_id = Auth::user()->company_id;
        } else {

            $company_id = $request->company_id;
        }



        $paymentCollection = PaymentCollection::find($request->id);
        $paymentCollection->company_id = $company_id;
        $paymentCollection->contact_person = $request->contact_person;
        $paymentCollection->position = $request->position;
        $paymentCollection->department = $request->department;
        $paymentCollection->billing_address = $request->billing_address;
        $paymentCollection->primary_email = $request->primary_email;
        $paymentCollection->secondary_email = $request->secondary_email;
        $paymentCollection->personal_mobile = $request->personal_mobile;
        $paymentCollection->company_mobile = $request->company_mobile;
        $paymentCollection->landline = $request->landline;
        $paymentCollection->collection_info = $request->collection_info;
        $paymentCollection->collection_address = $request->collection_address;
        $paymentCollection->collection_schedule = $request->collection_schedule;
        $paymentCollection->remarks = $request->remarks;
        $paymentCollection->special_instruction = $request->special_instruction;
        $paymentCollection->billed_to = $request->billed_to;
        $paymentCollection->billing = $request->billing;
        $paymentCollection->payment_collection = $request->payment_collection;
        $paymentCollection->retrieval = $request->retrieval;
        $paymentCollection->save();




        $response = [

            'status' => 'success',

            'message' => 'Collection Contact Details has been updated',

            'data' => $paymentCollection

        ];


        return response()->json($response);
    }



    public function deleteCollectionDetails(Request $request) {

        $paymentCollection = PaymentCollection::find($request->id);
        $paymentCollection->delete();


        $response = [

            'status' => 'success',

            'message' => 'Collection Contact Details has been Deleted',

        ];


        return response()->json($response);
    }



    public function saveHandlerTransaction(Request $request) {

        $handler_transaction = new HandlerTransaction();
        $handler_transaction->company_id = $request->company_id;
        $handler_transaction->name = Auth::user()->name;
        $handler_transaction->remarks = $request->remarks;
        $handler_transaction->save();


        $response = [

            'status' =>  'success',

            'message' => 'Handler Transaction has been added.',

            'data' => $handler_transaction

        ];


        return response()->json($response);


    }



    public function updateHandlerTransaction(Request $request) {

        $handler_transaction = HandlerTransaction::find($request->id);
        $handler_transaction->remarks = $request->remarks;
        $handler_transaction->save();


        $response = [

            'status' =>  'success',

            'message' => 'Handler Transaction has been updated.',

            'data' => $handler_transaction

        ];


        return response()->json($response);
    }



    public function deleteHandlerTransaction($id) {

        $handler_transaction = HandlerTransaction::find($id);
        if(is_object($handler_transaction)) {

            $handler_transaction->delete();
        }



        $response = [

            'status' =>  'success',

            'message' => 'Handler Transaction has been deleted.',

            'data' => $handler_transaction

        ];


        return response()->json($response);
    }



    public function saveFinanceTransaction(Request $request) {

        $finance_transaction = new FinanceTransaction();
        $finance_transaction->company_id = $request->company_id;
        $finance_transaction->name = Auth::user()->name;
        $finance_transaction->remarks = $request->remarks;
        $finance_transaction->save();


        $response = [

            'status' =>  'success',

            'message' => 'Finance Transaction has been added.',

            'data' => $finance_transaction

        ];


        return response()->json($response);
    }



    public function updateFinanceTransaction(Request $request) {

        $finance_transaction = FinanceTransaction::find($request->id);
        $finance_transaction->remarks = $request->remarks;
        $finance_transaction->save();


        $response = [

            'status' =>  'success',

            'message' => 'Finance Transaction has been updated.',

            'data' => $finance_transaction

        ];


        return response()->json($response);
    }



    public function deleteFinanceTransaction($id) {

        $finance_transaction = FinanceTransaction::find($id);
        if(is_object($finance_transaction)) {

            $finance_transaction->delete();
        }



        $response = [

            'status' =>  'success',

            'message' => 'Handler Transaction has been deleted.',

            'data' => $finance_transaction

        ];


        return response()->json($response);
    }



    public function savePODetails(Request $request) {

        $po = new PODetails();
        $po->company_id = $request->company_id;
        $po->po_number = $request->po_number;
        $po->po_amount =  $request->po_amount;
        $po->po_date = date('Y-m-d', strtotime($request->po_date));
        $po->remarks = $request->remarks;
        $po->save();


        $response = [

            'status' => 'success',

            'message' => 'PO Details has been saved',

            'data' => $po

        ];


        return response()->json($response);
    }



    public function updatePODetails(Request $request) {

        $po = PODetails::find($request->id);
        $po->po_number = $request->po_number;
        $po->po_amount =  $request->po_amount;
        $po->po_date = date('Y-m-d', strtotime($request->po_date));
        $po->remarks = $request->remarks;
        $po->save();


        $response = [

            'status' => 'success',

            'message' => 'PO Details has been updated',

            'data' => $po

        ];


        return response()->json($response);
    }



    public function deletePODetails($id) {

        $po = PODetails::find($id);
        if(is_object($po)) {

            $po->delete();
        }



        $response = [

            'status' => 'success',

            'message' => 'PO Details has been deleted',

        ];


        return response()->json($response);
    }



    public function getCompanyDetails($id = null) {

        if(Auth::user()->account_type == 'company') {

            $id = Auth::user()->company_id;
        }

        $company = Company::leftJoin('company_industries', 'company_industries.id', '=', 'companies.industry_id')

            ->select('companies.*', 'company_industries.industry')

            ->where('companies.id', $id)->first();
        $documents = CompanyDocument::where('company_id', $id);
        $users = User::where('company_id', $id);
        $directories = DB::table('company_directory_summaries as s')

            ->leftJoin('users as u', 'u.id', '=', 's.user_id')

            ->select('s.*', 'u.id as user_id', 'u.status')

            ->where('s.company_id', $id);
        $handler_transactions = HandlerTransaction::where('company_id', $id)->orderBy('id', 'DESC');
        $finance_transactions = FinanceTransaction::where('company_id', $id)->orderBy('id', 'DESC');
        $collection_contacts = PaymentCollection::where('company_id', $id);
        $po_details = PODetails::where('company_id', $id)->orderBy('id', 'DESC');


        $response = [

            'details' => $company,

            'documents' => $documents->get(),

            'users' => $users->get(),

            'directories' => $directories->get(),

            'handler_transactions' => $handler_transactions->get(),

            'finance_transactions' => $finance_transactions->get(),

            'collections' => $collection_contacts->get(),

            'po_details' => $po_details->get(),

        ];
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }

    public function createGDriveFolder($id) {
        $company = Company::find($id);

        $parent = env('GDRIVE_FOLDER');
        $gdrive = new GoogleDriveService();
        $gdrive_folder = $drive->createFolder($parent, $company->company_name);

        $company->gdrive_folder_id = $gdrive_folder;
        $company->save();

        return $company;
    }

}

