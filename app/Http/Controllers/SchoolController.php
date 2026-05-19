<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\School;
use App\User;
use Validator;

class SchoolController extends Controller
{
    private function getRerenceCode($n = 12) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
      
        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }
      
        return $randomString;
    }
    public function index() {
        return view('school.index');
    }

    public function get() {
        $schools = DB::select('SELECT *, (SELECT COUNT(*) FROM users where account_type=\'school\' and school_id=s.id GROUP BY school_id) as users, (SELECT COUNT(*) FROM users where account_type=\'applicant\' and school_id=s.id GROUP BY school_id) as applicants from schools AS s'); 
        return response()->json($schools);
    }
    public function save(Request $request) {
        $params = json_decode($request->getContent());
        $school = new School();
        $school->school_name = $params->school_name;
        $school->school_address = $params->school_address;
        $school->school_code = $params->school_code;
        $school->reference_code = $params->school_code . '-' . $this->getRerenceCode(12);
        $school->save();

        return $this->get();
    }

    public function update($id, Request $request) {
        $params = json_decode($request->getContent());
        $school = School::find($id);
        $school->school_name = $params->school_name;
        $school->school_address = $params->school_address;
        $school->school_code = $params->school_code;
        $school->save();

        return $this->get();
    }

    public function delete($id) {
        $applicants = User::where('school_id', $id);
        $users = User::where('company_id', $id)->where('account_type', 'school');
        if($applicants->count() > 0) {
            return response()->json([
                'message' => 'School record cannot be deleted because ' . $applicants->count() . ' applicants are connected to this school'
            ], 403);
        }
        if($users->count() > 0) {
            return response()->json([
                'message' => 'School record cannot be deleted because ' . $users->count() . ' users are connected to this school'
            ], 403);
        }

        $school = School::find($id);
        $school->delete();

        return response()->json([
            'message' => 'School record has been deleted'
        ], 202);
    }

    public function users() {
        return view('school.users');
    }

    public function getUsers($id) {
        $school = School::find($id);
        $users = User::where('school_id', $id)->where('account_type', 'school');
        return response()->json([
            'details' => $school,
            'users' => $users->get()
        ]);
    }

    public function saveUser($id, Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:users|email'
        ]);

        if($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = '-';
        $user->status = 'Not-Active';
        $user->account_type = 'school';
        $user->school_id = $id;
        $user->save();

        $mail_content = view('mail.user-password-reset', ['user' => $user])->render();
        $mail = new MailController();
        $mail->send($request->email, 'Magnus Job Fair - Account Activation', $mail_content);

        return response()->json($user);
    }

    public function updateUser($id, Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:users,email,' . $request->id
        ]);

        if($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::find($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return response()->json($user);
    }

    public function deleteUser($id, $user_id) {
        $user = User::find($user_id);
        $user->delete();

        return response()->json(['status' => 'success']);
    }

    public function getApplicantsBySchool($id) {
        $applicants = DB::table('applicants as a')
            ->leftJoin('users as u', 'a.user_id', '=', 'u.id')
            ->leftJoin('cm_applicant_faqs as f', 'f.applicant_id', '=', 'a.id')
            ->select('a.*', 'f.id as faq_id' ,'u.id as user_id', 'u.email', 'u.contact_no')
            ->where('u.school_id', $id);
        return response()->json($applicants->get());
    }
}

