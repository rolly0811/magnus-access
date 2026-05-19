<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailController extends Controller
{
    public function sendOld($email, $subject, $body) {
    	// $mail = new PHPMailer(true);

		// try {
		//     //Server settings

		// 	$mail->isSMTP();
		// 	$mail->Host       = 'smtp-relay.brevo.com';
		// 	$mail->SMTPAuth   = true;
		// 	$mail->Username   = '800e58001@smtp-brevo.com'; // Microsoft 365 email
		// 	$mail->Password   = '7ODB2K0tymkrGjXa';          // Microsoft 365 password
		// 	$mail->Port       = 587;
		
		// 	// Recipients
		// 	$mail->setFrom('no-reply@magnusjobfair.com', 'Magnus Job Fair');
		// 	$mail->addAddress($email);
		
		// 	// Content
		// 	$mail->isHTML(true);
		// 	$mail->Subject = $subject;
		// 	$mail->Body = $body;
		
		// 	$mail->send();

		//     return ['status' => 'success'];
		// } catch (Exception $e) {
		//     return ['status' => 'failed'];
		// }

		$consumerKey = env('TURBO_SMTP_KEY');
        $consumerSecret = env('TURBO_SMTP_SECRET');

		// Data to be sent
		$data = [
			"from" => "noreply@magnusjobfair.com",
            "to" => $email,
            "subject" => $subject,
            "html_content" => $body,
            "content" => $body
		];

		// Initialize cURL session
		$ch = curl_init('https://api.turbo-smtp.com/api/v2/mail/send');

		// Set cURL options
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Content-Type: application/json",
			"consumerKey: $consumerKey",
			"consumerSecret: $consumerSecret",
		]);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		// Execute cURL request
		$response = curl_exec($ch);

		// Close cURL session
		curl_close($ch);

		return $response;
    }

	public function send($email, $subject, $body) {
    	$apiKey = env('BREVO_KEY');

		// Data to be sent
		$data = [
			"sender" => [
				"name" => "Magnus Job Fair",
				"email" => "domingorolly11@gmail.com"
			],
			"to" => [
				["email" => $email, "name" => $email]
			],
			"subject" => $subject,
			"htmlContent" => $body
		];

		// Initialize cURL session
		$ch = curl_init('https://api.brevo.com/v3/smtp/email');

		// Set cURL options
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Content-Type: application/json",
			"api-key: $apiKey"
		]);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		// Execute cURL request
		$response = curl_exec($ch);

		curl_close($ch);

		return $response;
    }

	public function test() {
		return "test";
	}
}
