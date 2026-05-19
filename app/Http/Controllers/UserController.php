<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Validator;
use App\Http\Controllers\MailController;
use Auth;
use Hash;


class UserController extends Controller
{
    // public function reset($id) {
	// 	$user = User::find($id);
    // 	return view('user.activate', ['user' => $user]);	
    // }

    public function activateProcess(Request $request) {
    	if($request->password != $request->password_confirmation) {
    		return redirect()->back()->withErrors(['Passwords don\'t match.']);
    	}
    	else {
    		$user = User::find($request->id);
    		$user->password = bcrypt($request->password);
    		$user->status = 'Active';
    		$user->save();

    		return redirect('/login');
    	}
    }

	public function reset($id) {
		$user = User::find($id);
    	return view('auth.passwords.reset', ['user' => $user]);	
    }

	public function activate($id) {
		$user = User::find($id);
		if($user->status != 'Not-Active') {
			return redirect('/login');
		}
    	return view('user.activate', ['user' => $user]);	
    }


    public function resetProcess(Request $request) {
    	if($request->password != $request->password_confirmation) {
    		return redirect()->back()->withErrors(['Passwords don\'t match.']);
    	}
    	else {
    		$user = User::find($request->id);
    		$user->password = bcrypt($request->password);
    		$user->status = 'Active';
    		$user->save();

    		return redirect('/login');

    	}
    }

	public function index() {

		return view('user.index');
	}

	public function getUsers() {
		$users = User::whereNotIn('account_type', ['company', 'applicant', 'school']);
		return response()->json($users->get()	);
	}

	public function saveUser(Request $request) {
		$params = json_decode($request->getContent());
		$validatorData = [
			'name' => isset($params->name) ? $params->name : null,
			'email' => isset($params->email) ? $params->email : null,
			'account_type' => isset($params->account_type) ? $params->account_type : null
		];

		$validator = Validator::make($validatorData, [
			'email' => 'required|unique:users|email',
			'name' => 'required',
			'account_type' => 'required'
		]);
		
		if($validator->fails()) {
			return response()->json([
				'message' => $validator->messages()
			], 403);
		}

		$user = new User();
		$user->email = $params->email;
		$user->name = $params->name;
		$user->contact_no = isset($params->contact_no) ? $params->contact_no : null;
		$user->account_type = $params->account_type;
		$user->save();

		return response()->json([
			'message' => 'User has been created.',
			'data' => $user
		], 201);
	}

	public function updateUser($id, Request $request) {
		$params = json_decode($request->getContent());
		$validatorData = [
			'name' => isset($params->name) ? $params->name : null,
			'email' => isset($params->email) ? $params->email : null,
			'account_type' => isset($params->account_type) ? $params->account_type : null
		];

		$validator = Validator::make($validatorData, [
			'email' => 'required|unique:users,email,'. $params->id .',id|email',
			'name' => 'required',
			'account_type' => 'required'
		]);
		
		if($validator->fails()) {
			return response()->json([
				'message' => $validator->messages()
			], 403);
		}

		$user = User::find($id);
		$user->email = $params->email;
		$user->name = $params->name;
		$user->contact_no = isset($params->contact_no) ? $params->contact_no : null;
		$user->account_type = $params->account_type;
		$user->save();

		return response()->json([
			'message' => 'User has been Updated.',
			'data' => $user
		], 202);
	}

	public function deleteUser($id) {
		$user = User::find($id);
		if(is_object($user)) {
			$user->delete();
		}

		return response()->json([
			'message' => 'User has been deleted'
		], 201);
	}

	public function lockUserAccount($id) {
		$user = User::find($id);
		if($user->account_type == 'admin') {
			return response()->json([
				'message' => 'Administrator account cannot be locked!',
			], 403);
		}

		$action = $user->status == 'Active' ? 'Deactivated' : 'Active';
		if(is_object($user)) {
			$user->status = $action;
			$user->save();
		}

		$message = $action == 'Active' ? 'User account has been re-activated' : 'User account has been deactivated';
		return response()->json([
			'message' => $message,
			'data' => $user
		], 202);
	}

	public function sendResetPassword($id) {
		$user = User::find($id);

		$mailController = new MailController();
		
		$message = view('mail.user-password-reset', ['user' => $user])->render();
		$mailer = $mailController->send($user->email, "Magnus Job Fair - Reset Password", $message);

		return response()->json([
			'message' => 'Password Reset Link has been sent.', 
			'data' => $mailer
		]);
	}

	public function forgotPassword() {
		return view('auth.passwords.forgot');
	}

	public function sendResetPasswordViaEmail(Request $request) {
		$user = User::where('email', $request->email)->where('account_type', '!=', 'applicant')->first();
		if(is_object($user)) {

			$mailController = new MailController();
		
			$message = view('mail.user-password-reset', ['user' => $user])->render();

			$mailController->send($user->email, "Magnus Job Fair - Reset Password", $message);

			return redirect('/login')->with('success', 'Password Reset Link has been sent.');
		}

		return redirect()->back()->withInput()->withErrors(['Email is not registered in our system.']);
	}

	public function profile() {
		return view('profile.index');
	}

	public function getProfileDetails() {
		$user = User::find(Auth::user()->id);

		return response()->json($user);
	}

	public function resetPassword(Request $request) {
		if(!$request->new_password || !$request->password_confirmation) {
			return response()->json([
				'message' => 'Please fill out all fields' 
			], 400);
		}
		if($request->new_password != $request->password_confirmation) {
			return response()->json([
				'message' => 'Passwords didn\'t match' 
			], 400);
		}

		$user = User::find(Auth::user()->id);

		if(Hash::check($request->password, $user->password)) {
			$user->password = bcrypt($request->new_password);
			$user->save();
		}
		else {
			return response()->json([
				'message' => 'Invalid Password' 
			], 400);
		}

		return response()->json($user);
	}
}
