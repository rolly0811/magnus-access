<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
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
use Auth;

class APIController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    protected $host;

    public function testUserEmail($id) {
        if($id == 1) {
            $user = User::find(314);
            $protocol = empty($_SERVER['HTTPS'] ) ? 'http' : 'https';
            $host = $protocol . '://' . $_SERVER['HTTP_HOST']; 
            return view('mail.user', ['user' => $user, 'host' => $host]);
        }
    }

    public function __construct() {
        $this->host = (empty($_SERVER['HTTPS'] ) ? 'http' : 'https') . '://' . $_SERVER['HTTP_HOST']; 
    }

    public function loadFile() {
        $file = Excel::toArray('', storage_path('app/xls/1ID no Company.xlsx'));
        forEach($file[0] as $key => $val) {
            if($val[1]) {
                if($key > 0) {
                    $company_temp = CompanyTemp::where('company_name', $val[1])->first();
                    if(is_object($company_temp)) {
                        $company = new Company();
                        $company->id = $val[0];
                        $company->company_name = $company_temp->company_name;
                        $company->category_id = $company_temp->category_id;
                        $company->contact_person = $company_temp->contact_person;
                        $company->contact_no = $company_temp->contact_no;
                        $company->email = $company_temp->email;
                        $company->office_address = $company_temp->office_address;
                        $company->company_profile = $company_temp->company_profile;
                        $company->user_id = 1;
                        $company->type = $company_temp->type;
                        $company->logo = $company_temp->logo;
                        $company->video = $company_temp->video;
                        $company->status = $company_temp->status;
                        $company->fb_share = $company_temp->fb_share;
                        $company->valid_reapplication = $company_temp->valid_reapplication;
                        $company->del = $company_temp->del;
                        $company->add_by = $company_temp->add_by;
                        $company->save();
                    }
                    else {
                        $company = new Company();
                        $company->id = $val[0];
                        $company->company_name = $val[1];
                        $company->category_id = 1;
                        $company->contact_person = '';
                        $company->contact_no = '';
                        $company->email = '';
                        $company->office_address = '';
                        $company->company_profile = '';
                        $company->user_id = 1;
                        $company->type = 1;
                        $company->status = 'Active';
                        $company->fb_share = 0;
                        $company->valid_reapplication = '0,0,0';
                        $company->del = 0;
                        $company->add_by = 'Administrator';
                        $company->save();
                    }
                }
            }
        }
    }

    public function setApplicantPassword() {
        $user = User::select('account_id', 'password', 'photo', 'registration_type')
            ->where('account_type', 'applicant')
            ->where('account_id', '>=', 4722)
            ->get();

        forEach($user as $u) {
            $applicant = Applicant::where('account_id', $u->account_id)
                ->update([
                        'password' => bcrypt($u->password),
                        'photo' => $u->photo,
                        'registration_type' => $u->registration_type
                    ]);
        }

        // return bcrypt("test");
    }
}
