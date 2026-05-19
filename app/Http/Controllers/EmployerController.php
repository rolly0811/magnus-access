<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EmployerRegistration;
use App\BlockList;
use Session;

class EmployerController extends Controller
{
    public function newEmployer() {
        return view('misc.register');
    }

    private function getLocationByIP($ip) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.ipgeolocation.io/ipgeo?apiKey=723251a38e894693af87f4a66492ae32&ip=" . $ip);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch); 

        return json_decode($response);
    }

    public function saveEmployer(Request $request) {

        $checkIp = BlockList::where('ip_address', $request->ip());
        if(is_object($checkIp->first())) {
            Session::flash('success', 'Submitted Successfully');
            return redirect('/employer/new');
        }

        if(isset($this->getLocationByIP($request->ip())->country_code2)) {
            if($this->getLocationByIP($request->ip())->country_code2 != 'PH') {
                Session::flash('success', 'Submitted Successfully');
                return redirect('/employer/new');
            }
        }

        $employer = new EmployerRegistration();
        $employer->company = $request->company;
        $employer->office_address = $request->office_address;
        $employer->contact_person = $request->contact_person;
        $employer->position = $request->position;
        $employer->department = $request->department;
        $employer->mobile = $request->mobile;
        $employer->landline = $request->landline;
        $employer->ext = $request->ext;
        $employer->email = $request->email;
        $employer->registered_in = $request->registered_in;
        $employer->ip_address = $request->ip();
        $employer->save();
        
        Session::flash('success', 'Submitted Successfully');
        return redirect('/employer/new');
    }

    public function index() {
        return view('employer.index');
    }

    public function getEmployers() {
        $employers = EmployerRegistration::orderBy('id', 'desc');
        
        return response()->json($employers->get());
    }

    public function updateRemarks(Request $request, $id) {
        $employer = EmployerRegistration::find($id);
        $employer->remarks = $request->remarks;
        $employer->save();

        return response()->json($employer);
    }

    public function deleteEmployer($id) {
        $employer = EmployerRegistration::find($id);
        $employer->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }
}
