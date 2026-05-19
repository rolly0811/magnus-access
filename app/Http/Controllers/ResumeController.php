<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;

class ResumeController extends Controller
{
    public function parseResume($id)
    {
        $user = User::with(['applicant', 'applicant.experiences', 'applicant.technicalSkills'])->find($id);

        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'experiences' => $user->applicant->experiences,
            'technical_skills' => $user->applicant->technicalSkills
        ]);
        
    }
}
