<?php

namespace App\Http\Controllers;

use App\Applicant;
use App\CompanyProject;
use App\Services\DeepArchiveService;
use App\VirtualEventRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApplicantResumeController extends Controller
{
    protected $deepArchiveService;
    public function __construct(DeepArchiveService $deepArchiveService) {
        $this->deepArchiveService = $deepArchiveService;
    }
    public function index($id) {
        $project = DB::table('virtual_events as e')
            ->leftJoin('virtual_events_view as v', 'e.id', '=', 'v.event_id')
            ->leftJoin('virtual_event_details as d', 'v.id', '=', 'd.project_id')
            ->select('v.*' , 'v.id as project_id', 'e.*', 'e.event_id as event_id_str', 'd.links', 'd.files')
            ->where('v.id', $id)->first();
        
        return view('virtual-events.resumes.index', compact('project'));
    }

    public function syncApplicantResumes($id) {
        $users = VirtualEventRoom::where('project_id', $id)->distinct()->pluck('applicant_user_id');
        $applicants = Applicant::whereIn('user_id', $users)->limit(100)->get();

        foreach($applicants as $applicant) {
            if(!$applicant->resume) {
                continue; // Skip if no resume is available
            }
            if(!preg_match('/\.(pdf)$/i', $applicant->resume)) {
                continue; // Skip if resume is not a PDF
            }
            try {
                echo $this->deepArchiveService->uploadApplicantResume($id, $applicant);
            } catch (\Exception $e) {
                // Handle the exception (e.g., log the error)
                Log::error('Failed to upload resume for applicant ID ' . $applicant->id . ': ' . $e->getMessage());
            }
        }
    }
}
