<?php

namespace App\Services;

class DeepArchiveService
{
    public function getUploads($request) {
        $url = env('DEEPARCHIVE_URL') . '/api/documents?folder=' . $request->folder . "&search=" . $request->search;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Accept: application/json",
            "Bearer : " . env('DEEPARCHIVE_TOKEN')
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception($error);
        }

        curl_close($ch);

        return $response;
    }

    public function uploadApplicantResume($id, $applicant) {
        $url = env('DEEPARCHIVE_URL') . '/api/documents';

        $payload = [
            "name" => $applicant->firstname . " " . $applicant->lastname,
            "link" => config('app.url') . '/uploads/applicants/resume/' . $applicant->user_id . '/' . $applicant->resume,
            "directory" => $id . '/resumes',
            "tags" => $applicant->applying_for,
            "filename" => $applicant->resume,
            "host" => config('app.url'),
            "root" => env('DEEPARCHIVE_ROOT')
        ];
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Accept: application/json",
            "Authorization: Bearer " . env('DEEPARCHIVE_TOKEN')
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            curl_close($ch);
            throw new \Exception(curl_error($ch));
        }

        curl_close($ch);

        return $response;
    }
}