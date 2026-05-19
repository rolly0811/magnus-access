<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use App\VirtualEvent;
use App\VirtualEventView;
use App\CompanyProject;
use App\CompanyProjectInfo;
use App\Company;
use DB;
use Session;
use App\JobVacancy;
use App\VirtualEventDetails;
use App\VirtualEventRoom;
use App\VirtualEventRoomRecruiter;
use App\VirtualEventRoomChat;
use App\VirtualEventRoomNotification;
use App\VirtualEventRoomConversation;
use App\VirtualEventDetail;
use App\VirtualEventUser;
use App\VirtualEventRoomApplicant;
use App\CmAdditionalFaq;
use App\CmApplicantAdditionalFaq;
use App\CmApplicantFaq;
use App\User;
use Auth;
use DateTime;
use App\Services\VirtualEventService;

class VirtualEventController extends Controller
{
    public function virtualEvents() {
        return view('virtual-events.career-manager.index-new');
    }

    public function virtualEventsList() {
        return view('virtual-events.index');
    }

    public function eventDetails($type) {
        if($type == 'mega') {
            return view('virtual-events.event-details', [
                'event_type' => $type
            ]);
        }
        else {
            $companies = Company::orderBy('company_name', 'ASC')->selectRaw('id, company_name');
            return view('virtual-events.event-details', [
                'event_type' => $type, 
                'companies' => $companies->get()
            ]);
        }
    }

    public function editEventDetails($type, $id) {
        $event = VirtualEvent::find($id);
        if($type == 'mega') {
            return view('virtual-events.event-details-edit', ['event_type' => $type, 'event' => $event]);
        }
        else {
            $companies = Company::orderBy('company_name', 'ASC');
            return view('virtual-events.event-details-edit', [
                'event_type' => $type, 
                'event' => $event,
                'companies' => $companies->get()
            ]);
        }
        
    }

    public function getMegaEventDetails($id) {
        $event = VirtualEvent::find($id);
        return response()->json($event, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getJobVacancies($id) {
        $job_vacancies = JobVacancy::where('project_id', $id);
        return response()->json($job_vacancies->get());
    }

    public function getMegaEvents(Request $request) {
        $mega_events = VirtualEvent::orderBy('start_date', 'ASC')->where('event_type', 1);
        $exclusive_events = VirtualEvent::orderBy('start_date', 'ASC')->where('event_type', 2);
        if($request->has('status')) {
            if($request->status == 'expired') {
                $mega_events->where('end_date', '<', date('Y-m-d'));
                $exclusive_events->where('end_date', '<', date('Y-m-d'));
            }
            elseif($request->status == 'active') {
                $mega_events->where('end_date', '>=', date('Y-m-d'));
                $exclusive_events->where('end_date', '>=', date('Y-m-d'));
            }
        }
        return response()->json([
            'mega' => $mega_events->get(),
            'exclusive' => $mega_events->get()
        ]);
    }

    public function getAllEvents(Request $request) {
        $mega_events = VirtualEvent::orderBy('start_date', 'DESC')->where('event_type', 1);
        // $exclusive_events = VirtualEvent::orderBy('start_date', 'ASC')->where('event_type', 2);
        $exclusive_events = DB::table('virtual_events as e')
            ->leftJoin('company_projects as p', 'p.event_id', '=', 'e.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->selectRaw('e.*, p.id as project_id, c.company_name, (SELECT COUNT(*) FROM virtual_event_rooms WHERE project_id = p.id AND applicant_in = 1) as applicants')
            ->where('e.event_type', 2)
            ->orderBy('e.start_date', 'DESC');

        if($request->has('status')) {
            if ($request->status == 'active') {
                $mega_events->where('end_date', '>=', date('Y-m-d'));
                $exclusive_events->where('end_date', '>=', date('Y-m-d'));
            }
            elseif ($request->status == 'expired'){
                $mega_events->where('end_date', '<', date('Y-m-d'));
                $exclusive_events->where('end_date', '<', date('Y-m-d'));
            }
        }

        return response()->json([
            'mega' => $mega_events->get(),
            'exclusive' => $exclusive_events->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }
    

    public function saveEvent($type, Request $request) {
        $start_date = new DateTime($request->start_date);
        $end_date = new DateTime($request->end_date);
        $duration = $start_date->diff($end_date)->format('%a');

        if($request->id) {
            $event = VirtualEvent::find($request->id);
        }
        else {
            $event = new VirtualEvent();
        }

        $event->event_type = $type == 'mega' ? 1 : 2;
        $event->company_id = $type == 'mege' ? null : $request->company_id;
        $event->event_id = $request->event_id;
        $event->event_title = $request->title;
        $event->start_date = date('Y-m-d', strtotime($request->start_date));
        $event->end_date = date('Y-m-d', strtotime($request->end_date));
        $event->start_time = $request->start_time;
        $event->end_time = $request->end_time;
        $event->status = 'active';
        $event->duration = $duration + 1;
        $event->description = $request->description;
        $event->rotating_text = $request->rotating_text;
        $event->save();

        $event = VirtualEvent::find($event->id);
        
        if($request->hasFile('poster')) {
            $poster = $request->file('poster');
            $filename = 'poster.' . $poster->getClientOriginalExtension();
            $poster->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->poster = $filename;
        }
        if($request->hasFile('banner_right')) {
            $banner_right = $request->file('banner_right');
            $filename = 'banner_right.' . $banner_right->getClientOriginalExtension();
            $banner_right->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_right = $filename;
        }
        if($request->hasFile('banner_top_left')) {
            $banner_top_left = $request->file('banner_top_left');
            $filename = 'banner_top_left.' . $banner_top_left->getClientOriginalExtension();
            $banner_top_left->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_top_left = $filename;
        }

        if($request->hasFile('banner_top_right')) {
            $banner_top_right = $request->file('banner_top_right');
            $filename = 'banner_top_right.' . $banner_top_right->getClientOriginalExtension();
            $banner_top_right->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_top_right = $filename;
        }

        if($request->hasFile('banner_top_center')) {
            $banner_top_center = $request->file('banner_top_center');
            $filename = 'banner_top_center.' . $banner_top_center->getClientOriginalExtension();
            $banner_top_center->move('../../uploads/virtual-events/'. $type . '/' . $event->id, $filename);
            $event->banner_top_center = $filename;
        }

        if($request->hasFile('banner_major_sponsor')) {
            $banner_major_sponsor = $request->file('banner_major_sponsor');
            $filename = 'banner_major_sponsor.' . $banner_major_sponsor->getClientOriginalExtension();
            $banner_major_sponsor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_major_sponsor = $filename;
        }

        if($request->hasFile('banner_minor_sponsor')) {
            $banner_minor_sponsor = $request->file('banner_minor_sponsor');
            $filename = 'banner_minor_sponsor.' . $banner_minor_sponsor->getClientOriginalExtension();
            $banner_minor_sponsor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_minor_sponsor = $filename;
        }

        if($request->hasFile('banner_exhibitor')) {
            $banner_exhibitor = $request->file('banner_exhibitor');
            $filename = 'banner_exhibitor.' . $banner_exhibitor->getClientOriginalExtension();
            $banner_exhibitor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_exhibitor = $filename;
        }

        $event->save();

        return redirect('/virtual-events');
    }


    public function updateEventDetails($type, $id, Request $request) {
        $start_date = new DateTime($request->start_date);
        $end_date = new DateTime($request->end_date);
        $duration = $start_date->diff($end_date)->format('%a');

        $event = VirtualEvent::find($id);
        $event->event_id = $request->event_id;
        $event->event_title = $request->title;
        $event->start_date = date('Y-m-d', strtotime($request->start_date));
        $event->end_date = date('Y-m-d', strtotime($request->end_date));
        $event->start_time = $request->start_time;
        $event->end_time = $request->end_time;
        $event->duration = $duration + 1;
        $event->rotating_text = $request->rotating_text;
        $event->description = $request->description;
        $event->status = 'active';
        $event->save();
        
        if($request->hasFile('poster')) {
            $poster = $request->file('poster');
            $filename = 'poster.' . $poster->getClientOriginalExtension();
            $poster->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->poster = $filename;
        }
        if($request->hasFile('banner_right')) {
            $banner_right = $request->file('banner_right');
            $filename = 'banner_right.' . $banner_right->getClientOriginalExtension();
            $banner_right->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_right = $filename;
        }
        if($request->hasFile('banner_top_left')) {
            $banner_top_left = $request->file('banner_top_left');
            $filename = 'banner_top_left.' . $banner_top_left->getClientOriginalExtension();
            $banner_top_left->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_top_left = $filename;
        }

        if($request->hasFile('banner_top_right')) {
            $banner_top_right = $request->file('banner_top_right');
            $filename = 'banner_top_right.' . $banner_top_right->getClientOriginalExtension();
            $banner_top_right->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_top_right = $filename;
        }

        if($request->hasFile('banner_top_center')) {
            $banner_top_center = $request->file('banner_top_center');
            $filename = 'banner_top_center.' . $banner_top_center->getClientOriginalExtension();
            $banner_top_center->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_top_center = $filename;
        }

        if($request->hasFile('banner_major_sponsor')) {
            $banner_major_sponsor = $request->file('banner_major_sponsor');
            $filename = 'banner_major_sponsor.' . $banner_major_sponsor->getClientOriginalExtension();
            $banner_major_sponsor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_major_sponsor = $filename;
        }

        if($request->hasFile('banner_minor_sponsor')) {
            $banner_minor_sponsor = $request->file('banner_minor_sponsor');
            $filename = 'banner_minor_sponsor.' . $banner_minor_sponsor->getClientOriginalExtension();
            $banner_minor_sponsor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_minor_sponsor = $filename;
        }

        if($request->hasFile('banner_exhibitor')) {
            $banner_exhibitor = $request->file('banner_exhibitor');
            $filename = 'banner_exhibitor.' . $banner_exhibitor->getClientOriginalExtension();
            $banner_exhibitor->move('../../uploads/virtual-events/' . $type . '/' . $event->id, $filename);
            $event->banner_exhibitor = $filename;
        }

        $event->save();

        return redirect('/virtual-events');
    }

    public function deleteMegaEvent($id) {
        $event = VirtualEvent::find($id);
        $projects = CompanyProject::where('event_id', $id)->delete();
        $type = $event->event_type == 1 ? 'mega' : 'exclusive';
        File::deleteDirectory('../uploads/virtual-events/' . $type . '/' . $id);

        $event->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }


    public function updatePublishStatus($id, Request $request) {
        $event = VirtualEvent::find($id);
        $event->published = $event->published ? 0 : 1;
        $event->save();

        return response()->json($event);
    }

    public function updateApproveStatus($id, Request $request) {
        $event = VirtualEvent::find($id);
        $event->approved = $event->approved ? 0 : 1;
        $event->save();

        return response()->json($event);
    }

    function eventParticipants($id) {
        if(Auth::user()->account_type == 'career-manager') {
            return view('virtual-events.career-manager.participants');
        }
        else {
            return view('virtual-events.participants');
        }
    }

    

    function getEventParticipants($id) {
        if(Auth::user()->account_type == 'career-manager') {
            $virtual_events = DB::table('virtual_events_view as v')
                ->leftJoin('virtual_events as e', 'v.event_id', '=', 'e.id')
                ->leftJoin('users as u', 'u.id', '=', 'v.handler_id')
                ->select('v.*', 'e.event_id', 'e.event_title', 'e.start_date', 'e.end_date', 'u.name as handler')
                ->where('e.id', $id);

            $applicants = DB::table('virtual_event_registrations as r')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->leftJoin('applicants as a', 'u.id', '=', 'a.user_id')
                ->selectRaw('a.*, u.email, u.contact_no, r.date_registered')
                ->where('r.event_id', $id);

            $attendees = DB::table('event_visitors as v')
                ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
                ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
                ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
                ->leftJoin('virtual_events as e', 'e.id', '=', 'v.virtual_event_id')
                ->orderBy('v.id', 'DESC')
                ->selectRaw('v.id, e.id as eid, u.id as user_id, a.id as applicant_id, a.firstname, a.lastname, a.sex, a.highest_educational_level, a.resume, u.email, u.contact_no, ad.barangay, ad.municipality, ad.province, a.applying_for, e.event_id, e.event_title, v.went, v.date_attended, v.confirmed_by')
                ->where('v.went', 1)
                ->where('e.id', $id);

            $event_details = VirtualEvent::find($id);
            return response()->json([
                'details' => $event_details,
                'events' => $virtual_events->get(),
                'applicants' => $applicants->get(),
                'attendees' => $attendees->get(),
                'result_summary' => VirtualEventService::eventParticipantResultSummary($id)
            ], 200, [], JSON_NUMERIC_CHECK);
        }
        else {
            $applicants = DB::table('virtual_event_registrations as r')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->leftJoin('applicants as a', 'u.id', '=', 'a.user_id')
                ->selectRaw('a.*, u.email, u.contact_no, r.date_registered')
                ->where('r.event_id', $id);

            $attendees = DB::table('event_visitors as v')
                ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
                ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
                ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
                ->leftJoin('virtual_events as e', 'e.id', '=', 'v.virtual_event_id')
                ->orderBy('v.id', 'DESC')
                ->selectRaw('v.id, e.id as eid, u.id as user_id, a.id as applicant_id, a.firstname, a.lastname, a.sex, a.highest_educational_level, a.resume, u.email, u.contact_no, ad.barangay, ad.municipality, ad.province, a.applying_for, e.event_id, e.event_title, v.went, v.date_attended, v.confirmed_by')
                ->where('v.went', 1)
                ->where('e.id', $id);
            $virtual_events = VirtualEventView::where('category_id', 6)->where('event_id', $id)->where('project_status', 2);
            $event_details = VirtualEvent::find($id);
            return response()->json([
                'details' => $event_details,
                'events' => $virtual_events->get(),
                'applicants' => $applicants->get(),
                'attendees' => $attendees->get(),
                'result_summary' => VirtualEventService::eventParticipantResultSummary($id)
            ], 200, [], JSON_NUMERIC_CHECK);
        }
    }

    function eventParticipantDetails($id) {
        $project = CompanyProject::find($id);
        $virtual_event = VirtualEvent::find($project->event_id);
        return view('virtual-events.participant-details', [
            'event' => $virtual_event
        ]);
    }

    function getEventParticipantDetails($id) {
        $details = DB::table('virtual_events_view as p')
            ->leftJoin('virtual_event_details as d', 'p.id', '=', 'd.project_id')
            ->leftJoin('virtual_events as ve', 've.id', '=', 'p.event_id')
            ->select('p.*', 
                've.event_id as event_id_str', 've.event_title', 've.start_date', 've.end_date', 've.duration',
                've.start_date','d.event_hall_media', 'd.event_hall_media_type', 'd.media_file', 'd.media_type', 
                'd.introduction', 'd.links', 'd.files', 'd.generic_greetings')
            ->where('p.id', $id);

        $job_vacancies = JobVacancy::where('project_id', $id);
        $users = DB::table('virtual_event_users as vu')
            ->leftJoin('users as u', 'u.id', 'vu.user_id')
            ->select('vu.*', 'u.name', 'u.email', 'u.contact_no')
            ->where('vu.project_id', $id);

        return response()->json([
            'details' => $details->first(),
            'job_vacancies' => $job_vacancies->get(),
            'recruiters' => $users->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function virtualExclusiveEventDetails($id) {
        return view('virtual-events.exclusive-event-details');
    }

    public function updateVirtualExclusiveEventDetails($id, Request $request) {
        $project_info = CompanyProjectInfo::where('project_id', $id)->first();
        $virtual_details = VirtualEventDetails::where('project_id', $id)->first();
        if(is_object($virtual_details)) {
            $virtual_details = VirtualEventDetails::find($virtual_details->id);
        }
        else {
            $virtual_details = new VirtualEventDetails();
            $virtual_details->project_id = $id;
        }

        //Path will be ../uploads/projects/{id}/virtual-events/media
        //Path will be ../uploads/projects/{id}/virtual-events/files

        $virtual_details->introduction = $request->introduction;
        $virtual_details->generic_greetings = $request->generic_greetings;
        $virtual_details->media_type = $request->media_type;

        $files = [];
        $links = [];
        if($request->hasFile('file')) {
            foreach($request->file('file') as $idx => $f) {
                $ext = $f->getClientOriginalExtension();
                $filename = ($idx + 1) . '.' . $ext;
                $f->move(public_path('../../uploads/projects/' . $id . '/files'), $filename);
                $files[] = $filename;
            }
            $virtual_details->files = json_encode($files);
        }

        if($request->event_hall_display == 1) {
            if($request->hasFile('event_hall_media')) {
                $event_hall_file = $request->file('event_hall_media');
                $event_hall_filename = 'event-hall.' . $event_hall_file->getClientOriginalExtension();
                $event_hall_file->move(public_path('../../uploads/projects/' . $id), $event_hall_filename);
    
                $virtual_details->event_hall_media = $event_hall_filename;
                $virtual_details->event_hall_media_type = $request->event_hall_display;
            }
        }
        else {
            if($request->event_hall_display == 2) {
                if($request->hasFile('event_hall_media')) {
                    $event_hall_file = $request->file('event_hall_media');
                    $event_hall_filename = 'event-hall.' . $event_hall_file->getClientOriginalExtension();
                    $event_hall_file->move(public_path('../../uploads/projects/' . $id), $event_hall_filename);
        
                    $virtual_details->event_hall_media = $event_hall_filename;
                    $virtual_details->event_hall_media_type = 2;
                }
            }
        }

        if($request->exhibit_room_display == 1) {
            if($request->hasFile('image')) {
                $image = $request->image;
                $image_filename = 'exhibit-room.' . $image->getClientOriginalExtension();
                $image->move(public_path('../../uploads/projects/' . $id), $image_filename);
    
                $virtual_details->media_file = $image_filename;
                $virtual_details->media_type = 1;
            }
        }
        else {
            if($request->has('youtube_video')) {
                $virtual_details->media_file = $request->youtube_video;
                $virtual_details->media_type = 2;
            }
        }

        $virtual_details->links = json_encode($request->link);
        $virtual_details->save();

        return redirect()->back();
    }

    function getUsersByCompany($id) {
        $project = CompanyProject::find($id);
        $company_id = $project->company_id;

        $users = DB::table('users AS u')
            ->leftJoin('virtual_event_users as vu', 'u.id', '=', 'vu.user_id')
            ->where('vu.project_id', $id)
            ->select('vu.*', 'u.name', 'u.email', 'u.contact_no');

        $users = DB::select('SELECT * FROM users WHERE company_id='. $company_id .' AND id NOT IN (SELECT user_id FROM virtual_event_users WHERE project_id = '. $id .')');

        return response()->json($users);
    }

    function saveParticipantUser($id, Request $request) {
        $recruiters = VirtualEventUser::where('project_id', $id);
        $project_details = CompanyProjectInfo::where('project_id', $id)->first();
        // if($project_details->package_type == 1) {
        //     if($recruiters->count() >= 6) {
        //         return response()->json([
        //             'status' => 'failed',
        //             'message' => 'Maximum number(6) of recruiters has been reached!'
        //         ], 401);
        //     }
        // }
        // if($project_details->package_type == 2) {
        //     if($recruiters->count() >= 4) {
        //         return response()->json([
        //             'status' => 'failed',
        //             'message' => 'Maximum number(4) of recruiters has been reached!'
        //         ], 401);
        //     }
        // }
        // if($project_details->package_type == 3) {
        //     if($recruiters->count() >= 2) {
        //         return response()->json([
        //             'status' => 'failed',
        //             'message' => 'Maximum number(2) of recruiters has been reached!'
        //         ], 401);
        //     }
        // }
        
        $recruiter = new VirtualEventUser();
        $recruiter->project_id = $id;
        $recruiter->user_id = $request->user_id;
        $recruiter->save();

        $recruiters = DB::table('virtual_event_users as vu')
            ->leftJoin('users as u', 'u.id', 'vu.user_id')
            ->select('vu.*', 'u.name', 'u.email', 'u.contact_no')
            ->where('vu.project_id', $id);

        return response()->json($recruiters->get());
    }

    function deleteParticipantUser($id, $recruiter_id) {
        $recruiter = VirtualEventUser::find($recruiter_id);
        $recruiter->delete();

        return response()->json(
            ['status' => 'success']
        );
    }
    
    function saveJobVacancy($id, Request $request) {
        if($request->has('id')) {
            $job_vacancy = JobVacancy::find($request->id);
        }
        else {
            $job_vacancy = new JobVacancy();
            $job_vacancy->project_id = $id;
        }

        $job_vacancy->job_title = $request->job_title;
        $job_vacancy->job_vacancies = $request->job_vacancies;
        $job_vacancy->job_description = $request->job_description;
        $job_vacancy->qualifications = $request->qualifications;
        $job_vacancy->compensation = $request->compensation;
        $job_vacancy->status = isset($request->status) ? $request->status : 0;
        $job_vacancy->save();
        return response()->json($job_vacancy);
    }

    public function deleteJobVacancy($id) {
        $job_vacancy = JobVacancy::find($id);
        $job_vacancy->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function updateParticipantDetails($id, Request $request) {
        $project_info = CompanyProjectInfo::where('project_id', $id)->first();
        $virtual_details = VirtualEventDetails::where('project_id', $id)->first();
        if(is_object($virtual_details)) {
            $virtual_details = VirtualEventDetails::find($virtual_details->id);
        }
        else {
            $virtual_details = new VirtualEventDetails();
            $virtual_details->project_id = $id;
        }

        //Path will be ../uploads/projects/{id}/virtual-events/media
        //Path will be ../uploads/projects/{id}/virtual-events/files

        $virtual_details->introduction = $request->introduction;
        $virtual_details->generic_greetings = $request->generic_greetings;
        $virtual_details->media_type = $request->media_type;

        $files = [];
        $links = [];
        if($request->hasFile('file')) {
            foreach($request->file('file') as $idx => $f) {
                $ext = $f->getClientOriginalExtension();
                $filename = ($idx + 1) . '.' . $ext;
                $f->move(public_path('../../uploads/projects/' . $id . '/files'), $filename);
                $files[] = $filename;
            }
            $virtual_details->files = json_encode($files);
        }

        if($project_info->package_type == 1) {
            // if($request->hasFile('video')) {
            //     $file = $request->file('video');
            //     $filename = 'video.' . $file->getClientOriginalExtension();
            //     $file->move(public_path('../../uploads/projects/' . $id), $filename);
            //     $virtual_details->media_file = $filename;
            //     $virtual_details->media_type = 2;
            // }

            $virtual_details->media_file = $request->youtube_video;
            $virtual_details->media_type = 2;

            if($request->hasFile('event_hall_media')) {
                $event_hall_file = $request->event_hall_media;
                $event_hall_filename = 'event-hall.' . $event_hall_file->getClientOriginalExtension();
                $event_hall_file->move(public_path('../../uploads/projects/' . $id), $event_hall_filename);
    
                $virtual_details->event_hall_media = $event_hall_filename;
            }
        }

        if($project_info->package_type == 2) {
            if($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = 'image.' . $file->getClientOriginalExtension();
                $file->move(public_path('../../uploads/projects/' . $id), $filename);
                $virtual_details->media_file = $filename;
                $virtual_details->media_type = 1;
            }
        }
        
        $virtual_details->links = json_encode($request->link);
        $virtual_details->save();

        return redirect()->back();
    }

    public function virtualRoom($id) {
        if(Auth::user()->account_type == 'company') {
            $project = CompanyProject::find($id);
            $virtual_event = VirtualEvent::find($project->event_id);
            if($virtual_event->event_type == 1 || $virtual_event->event_type == 2) {
                $authorized_user = VirtualEventUser::where('user_id', Auth::user()->id)
                    ->where('project_id', $id)
                    ->first();
                
                if(!is_object($authorized_user)) {
                    return redirect('/virtual-events/participant-details/' . $id);
                }
            }
            else {
                if($virtual_event->company_id == Auth::user()->company_id) {
                    return view('virtual-events.virtual-room');
                }
                else {
                    return redirect('/virtual-events/participant-details/' . $id);
                }
            }
            
        }
        return view('virtual-events.virtual-room');
    }

    public function getApplicationSummary ($id) {
        $applications = VirtualEventRoom::where('project_id', $id)
            ->where('applicant_in', 1);
        $summary = [
            'total_applications' => $applications->count(),
            'progress' => [
                'waiting' => 0,
                'on_going' => 0,
                'done' => 0,
                'untouched' => 0
            ],
            'final_status' => [
                'not_qualified' => 0,
                'mismatch' => 0,
                'hots' => 0,
                'qualified' => 0,
                'short_listed' => 0,
                'failed' => 0,
                'passed' => 0,
                'hired' => 0,
                'withdrawn' => 0
            ]
        ];
        foreach($applications->get() as $a) {
            if($a->progress == 'waiting') {
                $summary['progress']['waiting'] += 1;
            }
            elseif($a->progress == 'on-going') {
                $summary['progress']['on_going'] += 1;
            }
            elseif($a->progress == 'done') {
                $summary['progress']['done'] += 1;
            }
            else {
                $summary['progress']['untouched'] += 1;
            }

            //Not qualified
            // Shortlisted
            // Failed
            // Passed
            // Hired
            //Mismatch
            //HOTS
            if($a->final_status == 'Not qualified') {
                $summary['final_status']['not_qualified'] += 1;
            }
            elseif($a->final_status == 'Mismatch') {
                $summary['final_status']['mismatch'] += 1;
            }
            elseif($a->final_status == 'HOTS') {
                $summary['final_status']['hots'] += 1;
            }
            elseif($a->final_status == 'Qualified') {
                $summary['final_status']['qualified'] += 1;
            }
            elseif($a->final_status == 'Shortlisted') {
                $summary['final_status']['short_listed'] += 1;
            }
            elseif($a->final_status == 'Failed') {
                $summary['final_status']['failed'] += 1;
            }
            elseif($a->final_status == 'Passed') {
                $summary['final_status']['passed'] += 1;
            }
            elseif($a->final_status == 'Hired') {
                $summary['final_status']['hired'] += 1;
            }
            elseif($a->final_status == 'Withdrawn') {
                $summary['final_status']['withdrawn'] += 1;
            }
        }

        return $summary;
    }

    public function getVirtualRoom($id) {
        $project = DB::table('virtual_events as e')
            ->leftJoin('virtual_events_view as v', 'e.id', '=', 'v.event_id')
            ->leftJoin('virtual_event_details as d', 'v.id', '=', 'd.project_id')
            ->select('v.*' , 'v.id as project_id', 'e.*', 'e.event_id as event_id_str', 'd.links', 'd.files')
            ->where('v.id', $id);
        $project = $project->first();
        $project->summary = $this->getApplicationSummary($id);

        
        return response()->json($project, 200, [], JSON_NUMERIC_CHECK);
    }

    public function getActiveVisitors($id) {
        $project = CompanyProject::find($id);
        $company = Company::find($project->company_id);
        $visitors = VirtualEventRoom::where('project_id', $id)
            ->whereNull('user_id')
            ->whereNotNull('job_vacancy_id');

        return response()->json([
            'project' => $project,
            'company' => $company,
            'visitors' => $visitors->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function getVirtualRoomApplicants(Request $request, $id) {
        //For Recruiter Online Status
        $recruiter = null;
        if(!$request->recruiter_id) {
            if($request->event_id) {
                $recruiter = VirtualEventRoomRecruiter::where('event_id', $request->event_id)
                    ->where('project_id', $request->project_id)
                    ->where('user_id', Auth::user()->id);
                if(is_object($recruiter->first())) {
                    $recruiter->update([
                        'last_online' => date('Y-m-d H:i:s')
                    ]);

                    $recruiter = $recruiter->first();
                }
                else {
                    $recruiter = new VirtualEventRoomRecruiter();
                    $recruiter->event_id = $request->event_id;
                    $recruiter->project_id = $request->project_id;
                    $recruiter->user_id = Auth::user()->id;
                    $recruiter->last_online = date('Y-m-d H:i:s');
                    $recruiter->save();
                }
            }
        }
        else {
            $recruiter = VirtualEventRoomRecruiter::find($request->recruiter_id);
            $recruiter->last_online = date('Y-m-d H:i:s');
            $recruiter->save();
        }
        
        if($request->status == '') {
            $visitors = DB::select('SELECT r.id, r.applicant_user_id, conv.id AS conversation_id, u.name, u.photo, u.status, chat.message, chat.created_at, chat.is_read FROM virtual_event_rooms as r
            LEFT JOIN (SELECT * FROM virtual_event_room_conversations WHERE user_id=' . Auth::user()->id . ') as conv ON r.id=conv.virtual_room_id
            LEFT JOIN (SELECT * FROM virtual_event_room_chats WHERE id IN (SELECT max(id) FROM virtual_event_room_chats GROUP BY conversation_id)) AS chat ON chat.conversation_id=conv.id
            INNER JOIN users as u ON u.id=r.applicant_user_id 
            WHERE r.project_id=' . $id . ' ORDER BY chat.created_at DESC');

            return response()->json($visitors, 200, [], JSON_NUMERIC_CHECK);
        }
        elseif($request->status == 'untouched') {
            $visitors = DB::select('SELECT r.id, r.applicant_user_id, conv.id AS conversation_id, u.name, u.photo, u.status, chat.message, chat.created_at, chat.is_read FROM virtual_event_rooms as r
            LEFT JOIN (SELECT * FROM virtual_event_room_conversations WHERE user_id=' . Auth::user()->id . ') as conv ON r.id=conv.virtual_room_id
            LEFT JOIN (SELECT * FROM virtual_event_room_chats WHERE id IN (SELECT max(id) FROM virtual_event_room_chats GROUP BY conversation_id)) AS chat ON chat.conversation_id=conv.id
            INNER JOIN users as u ON u.id=r.applicant_user_id 
            WHERE r.progress IS NULL AND r.project_id=' . $id . ' ORDER BY chat.created_at DESC');

            return response()->json($visitors, 200, [], JSON_NUMERIC_CHECK);
        }
        else {
            $visitors = DB::select('SELECT r.id, r.applicant_user_id, conv.id AS conversation_id, u.name, u.photo, u.status, chat.message, chat.created_at, chat.is_read FROM virtual_event_rooms as r
            LEFT JOIN (SELECT * FROM virtual_event_room_conversations WHERE user_id=' . Auth::user()->id . ') as conv ON r.id=conv.virtual_room_id
            LEFT JOIN (SELECT * FROM virtual_event_room_chats WHERE id IN (SELECT max(id) FROM virtual_event_room_chats GROUP BY conversation_id)) AS chat ON chat.conversation_id=conv.id
            INNER JOIN users as u ON u.id=r.applicant_user_id 
            WHERE r.progress LIKE \'%' . $request->status . '%\' AND r.project_id=' . $id . ' ORDER BY chat.created_at DESC');

            return response()->json($visitors, 200, [], JSON_NUMERIC_CHECK);
        }
        
    }

    public function checkUpdates(Request $request) {
        $online_applicants = VirtualEventRoomApplicant::where('last_online', '>=', date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s')) - 30))
            ->select('user_id');
        
        $conversations = DB::select('SELECT c.is_read FROM virtual_event_room_chats as c 
            LEFT JOIN virtual_event_room_conversations as conv ON conv.id=c.conversation_id
            WHERE c.is_read=0 AND c.sender=\'applicant\' AND conv.user_id=' . Auth::user()->id);

        $new_chats = 0;
        if($request->chatbox_open) {
            $chats = VirtualEventRoomChat::where('conversation_id', $request->conversation_id)
                ->where('is_read', 0)
                ->where('sender', 'applicant');
            $new_chats = $chats->count();
        }

        //For Recruiter Online Status
        $recruiter = null;
        if(!$request->recruiter_id) {
            if($request->event_id) {
                $recruiter = VirtualEventRoomRecruiter::where('event_id', $request->event_id)
                    ->where('project_id', $request->project_id)
                    ->where('user_id', Auth::user()->id);
                if(is_object($recruiter->first())) {
                    $recruiter->update([
                        'last_online' => date('Y-m-d H:i:s')
                    ]);

                    $recruiter = $recruiter->first();
                }
                else {
                    $recruiter = new VirtualEventRoomRecruiter();
                    $recruiter->event_id = $request->event_id;
                    $recruiter->project_id = $request->project_id;
                    $recruiter->user_id = Auth::user()->id;
                    $recruiter->last_online = date('Y-m-d H:i:s');
                    $recruiter->save();
                }
            }
        }
        else {
            $recruiter = VirtualEventRoomRecruiter::find($request->recruiter_id);
            $recruiter->last_online = date('Y-m-d H:i:s');
            $recruiter->save();
        }
        
        
        return response()->json([
            'has_updates' => count($conversations),
            'new_chats' => $new_chats,
            'online' => $online_applicants->get(),
            'recruiter_id' => is_object($recruiter) ? $recruiter->id : $request->recruiter_id
        ], 200, [], JSON_NUMERIC_CHECK);
        /*
        SELECT c.is_read FROM virturl_room_chats as c 
        LEFT JOIN virtual_room_conversations as conv ON conv.id=c.conversation_id
        WHERE conv.user_id=

        */
    }

    public function getApplicantDetails($room_id) {
        $details = DB::table('virtual_event_rooms as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('applicants as a', 'u.id', '=', 'a.user_id')
            ->leftJoin('applicant_present_addresses as ad', 'a.id', '=', 'ad.applicant_id')
            ->leftJoin('job_vacancies as v', 'v.id', '=', 'r.job_vacancy_id')
            ->leftJoin('cm_applicant_faqs as f', 'a.id', '=', 'f.applicant_id')
            ->where('r.id', $room_id)
            ->select('a.id as applicant_id', 'a.resume', 'f.id as faq_id','a.career_manager_id as app_cm_id','a.firstname', 'a.middlename', 'a.lastname', 'a.highest_educational_level', 'u.email', 'ad.house_no', 'ad.id as present_address_id','ad.barangay', 'ad.municipality', 'ad.province', 'u.account_type', 'u.contact_no' ,'v.job_title', 'u.photo', 'r.*');
        
        return response()->json($details->first(), 200, [], JSON_NUMERIC_CHECK);
    }


    public function getChats($conversation_id) {
        $messages = DB::table('virtual_event_room_conversations as conv')
            ->leftJoin('users as u', 'u.id', '=', 'conv.user_id')
            ->leftJoin('users as a', 'a.id', '=', 'conv.applicant_user_id')
            ->leftJoin('virtual_event_room_chats as c', 'conv.id', '=', 'c.conversation_id')
            ->select('u.name as recruiter_name', 'u.photo as recruiter_photo', 'a.name as applicant_name', 'a.photo as applicant_photo', 'c.*')
            ->where('conv.interviewer', Auth::user()->account_type)
            ->where('conv.id', $conversation_id)
            ->orderBy('c.created_at', 'DESC');
        
        $update = VirtualEventRoomChat::where('conversation_id', $conversation_id)
            ->where('sender', 'applicant')
            ->update(['is_read' => 1]);
        return response()->json($messages->get());
    }

    public function sendChat($room_id, Request $request) {
        preg_match_all('/http*.+\.*|\\r/',$request->message, $matches);
        $message = $request->message;
        foreach($matches[0] as $m) {
            $link = '<a target="_blank" href="'. $m .'">' . $m . '</a>';
            $message = str_replace($m, $link, $message);
        }

        $chat = new VirtualEventRoomChat();
        $chat->virtual_room_id = $room_id;
        $chat->conversation_id = $request->conversation_id;
        $chat->message = $message;
        $chat->sender = Auth::user()->account_type;
        $chat->is_read = 0;
        $chat->save();

        return $this->getChats($chat->conversation_id);
    }

    // public function getNotifications($room_id) {
    //     $notifications = VirtualEventRoomNotification::where('virtual_room_id', $room_id)->where('user_id', Auth::user()->id);
    //     $notif_count = $notifications->count();
    //     $notifications->delete();

    //     return response()->json([
    //         'has_notification' => $notif_count
    //     ]);
    // }

    public function setOnlineStatus($id, Request $request) {
        $recruiter = VirtualEventRoomRecruiter::where('project_id', $id)
            ->where('user_id', Auth::user()->id)
            ->first();
        
        if(is_object($recruiter)) {
            if($request->is_online == 0) {
                return response()->json([
                    'is_online' => 1
                ]);
            }
            else {
                $recruiter = VirtualEventRoomRecruiter::find($recruiter->id);
                $recruiter->delete();

                return response()->json([
                    'is_online' => 0
                ]);
            }
        }
        else {
            $project = CompanyProject::find($id);

            $recruiter = new VirtualEventRoomRecruiter();
            $recruiter->event_id = $project->event_id;
            $recruiter->project_id = $id;
            $recruiter->user_id = Auth::user()->id;
            $recruiter->save();

            return response()->json([
                'is_online' => 1
            ]);
        }
    }

    public function admitApplicant($room_id) {
        $virtual_room = VirtualEventRoom::find($room_id);
        $virtual_event_details = VirtualEventDetail::where('project_id', $virtual_room->project_id)->first();
        
        $conversation = VirtualEventRoomConversation::where('virtual_room_id', $room_id)
            ->where('user_id', Auth::user()->id)
            ->first();
        if(!is_object($conversation)) {
            $conversation = new VirtualEventRoomConversation();
            $conversation->virtual_room_id = $room_id;
            $conversation->user_id = Auth::user()->id;
            $conversation->applicant_user_id = $virtual_room->applicant_user_id;
            $conversation->interviewer = Auth::user()->account_type;
            $conversation->save();
        }

        $chat = new VirtualEventRoomChat();
        $chat->virtual_room_id = $room_id;
        $chat->conversation_id = $conversation->id;
        $chat->message = $virtual_event_details->generic_greetings;
        $chat->sender = 'recruiter';
        $chat->is_read = 0;
        $chat->save();

        if(Auth::user()->account_type == 'company') {
            $virtual_room->admitted_at = date('Y-m-d H:i:s');
            $virtual_room->admitted_by = Auth::user()->name;
            $virtual_room->save();
        }

        return response()->json([
            'status' => 'success',
            'data' => $conversation,
            'chat' => $chat
        ]);
    }

    public function saveApplicationDetails($room_id, Request $request) {
        $virtual_room = VirtualEventRoom::find($room_id);
        $virtual_room->date_hired = $request->date_hired ? date('Y-m-d', strtotime($request->date_hired)) : null;
        $virtual_room->final_status = $request->final_status;
        $virtual_room->application_process = $request->application_process;
        $virtual_room->progress = $request->progress;
        if(Auth::user()->account_type == 'career-manager') {
            $virtual_room->career_manager_remarks = $request->career_manager_remarks;
        }
        else {
            $virtual_room->company_remarks = $request->company_remarks;
        }

        $virtual_room->save();

        return response()->json($virtual_room);
    }

    public function exportApplicants($project_id, Request $request) {

        $project_info = CompanyProjectInfo::where('project_id', $project_id)->first();
        
        $applicants = DB::table('virtual_event_rooms as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('applicants as a', 'u.id', '=', 'a.user_id')
            ->leftJoin('job_vacancies as v', 'v.id', '=', 'r.job_vacancy_id')
            ->select(
                'u.id as user_id', 
                'a.id as applicant_id',
                'a.firstname', 
                'a.lastname', 
                'u.contact_no', 
                'u.email',
                'v.job_title',
                'r.applied_before', 
                'r.worked_before' ,
                'r.application_process', 
                'r.progress', 
                'r.final_status', 
                'r.date_hired', 
                'r.company_remarks', 
                'r.career_manager_remarks',
                'r.created_at',
            )
            ->where('r.project_id', $project_id)
            ->where('r.applicant_in', 1)
            ->get();

        $columns = array('Last Name', 'First Name', 'Contact No', 'Email', 'Job Title', 'Application Date', 'Applied Before', 'Worked Before', 'Application Process', 'Progress', 'Final Status', 'Date Hired', 'CM Remarks', 'Company Remarks');

        $rows = [];
        
        if($project_info->package_type < 3) {
            $answer_types = [];
            $columns[] = 'Employment Status'; //employment_status
            $columns[] = 'City'; //city
            $columns[] = 'School'; //school
            $columns[] = 'Course'; //course
            $columns[] = 'SY'; //sy_start - sy_end
            $columns[] = 'Diploma'; //diploman
            $columns[] = 'Govt Id'; //govt_ids
            $columns[] = 'Educational Attainment'; //educational_attainment
            $columns[] = 'Experience'; //
            $columns[] = 'Expected Salary'; //expected_salary
            $columns[] = 'Employment Availability'; //employment_availability
            $columns[] = 'Preferred Shift'; //preferred_shift
            $columns[] = 'On-Site Work'; //can_work_onsite
            $columns[] = 'Willing to Travel'; //travel
            $columns[] = 'Willing to do Field Works'; //field_work
            $columns[] = 'Willing to Relocate'; //relocate
            $columns[] = 'Work from Home'; //work_from_home
            $columns[] = 'Previous Employee'; //prev_employee
            $columns[] = 'Position'; //prev_employee_position
            $columns[] = 'Date'; //prev_employee_date
            $columns[] = 'Has Previous Application'; //prev_application
            $columns[] = 'Date'; //prev_application_date
            $additional_faq = CmAdditionalFaq::orderBy('id', 'ASC');
            foreach($additional_faq->get() as $f) {
                $columns[] = $f->question;
                $answer_types[$f->id] = $f->answer_type;
            }
        }

        $rows[] = $columns;
        foreach ($applicants as $v) {
            if($project_info->package_type < 3) {
                $govt_ids = [
                    "SSS",
                    "TIN",
                    "Driver's License",
                    "PRC",
                    "Philhealth",
                    "Voter's ID",
                    "NBI Clearance",
                    "NBI ID",
                    "HMID ID"
                ];
                $additional_faq = CmApplicantAdditionalFaq::where('applicant_id', $v->applicant_id)->orderBy('cm_additional_faq_id', 'ASC')->get();
                $faq = CmApplicantFaq::where('applicant_id', $v->applicant_id)->first();
                $ids = [];
                if(is_object($faq)) {
                    foreach($govt_ids as $index => $i) {
                        $saved_ids = json_decode($faq->govt_ids, true);
                        if($saved_ids[$index + 1]) {
                            $ids[] = $i;
                        }
                    }
    
                    $row = array(
                        $v->firstname, 
                        $v->lastname,
                        $v->contact_no,
                        $v->email,
                        $v->job_title,
                        $v->created_at,
                        $v->applied_before ? 'Yes' : 'No',
                        $v->worked_before ? 'Yes' : 'No',
                        $v->application_process,
                        $v->progress ? $v->progress : '',
                        $v->final_status,
                        $v->date_hired,
                        $v->career_manager_remarks,
                        $v->company_remarks,
                        $faq->employment_status,
                        $faq->city,
                        $faq->school,
                        $faq->course,
                        $faq->sy_start . '-' . $faq->sy_end,
                        $faq->diploma,
                        implode(', ', $ids),
                        $faq->educational_attainment,
                        '',
                        $faq->expected_salary,
                        $faq->employment_availability,
                        $faq->preferred_shift,
                        $faq->can_work_onsite ? 'Yes' : 'No',
                        $faq->travel ? 'Yes' : 'No',
                        $faq->field_work ? 'Yes' : 'No',
                        $faq->relocate ? 'Yes' : 'No',
                        $faq->work_from_home ? 'Yes' : 'No',
                        $faq->prev_employee ? 'Yes' : 'No',
                        $faq->prev_employee_date_position,
                        $faq->prev_employee_date,
                        $faq->prev_application ? 'Yes' : 'No',
                        $faq->prev_application_date,
                    );
    
                    foreach($additional_faq as $a) {
                        if($answer_types[$a->cm_additional_faq_id] == 'checkbox') {
                            $row[] = $a->answer ? 'Yes' : 'No';
                        }
                        else {
                            $row[] = $a->answer;
                        }
                    }
                }
                else {
                    $row = array(
                        $v->firstname, 
                        $v->lastname,
                        $v->contact_no,
                        $v->email,
                        $v->job_title,
                        $v->created_at,
                        $v->applied_before ? 'Yes' : 'No',
                        $v->worked_before ? 'Yes' : 'No',
                        $v->application_process,
                        $v->progress,
                        $v->final_status,
                        $v->date_hired,
                        $v->career_manager_remarks,
                        $v->company_remarks
                    );
                }
            }
            else {
                $row = array(
                    $v->firstname, 
                    $v->lastname,
                    $v->contact_no,
                    $v->email,
                    $v->job_title,
                    $v->created_at,
                    $v->applied_before ? 'Yes' : 'No',
                    $v->worked_before ? 'Yes' : 'No',
                    $v->application_process,
                    $v->progress ? $v->progress : '',
                    $v->final_status,
                    $v->date_hired,
                    $v->career_manager_remarks,
                    $v->company_remarks
                );
            }
            $rows[] = $row;
        }

            // fclose($file);
        // };

        $company = preg_replace('/[.,]/', '', $request->company);
        $fileName = $request->event_id . ' -'. $company. '-applicants-' . date('Y-m-d') . '.csv';

        $headers = array(
            "Content-type"        => "text/csv;charset=UTF-8",
            "Content-Transfer-Encoding"   => "UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $callback = function() use($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach($rows as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function applications() {
        return view('virtual-events.career-manager.ve-applicant.index');
    }

    public function f2fAttendees($id) {
        return view('virtual-events.f2f-attendees');
    }

    public function getF2FAttendees(VirtualEventService $virtualEventService, $id) {
        $details = $virtualEventService->getEventDetails($id);
        $attendees = $virtualEventService->getAttendees($id);
        return response()->json(
            [
                'details' => $details,
                'attendees' => $attendees
            ]
        );
    }
    
    public function exportF2FAttendees(VirtualEventService $virtualEventService, $id) {
        $details = $virtualEventService->getEventDetails($id);
        $attendees = $virtualEventService->getAttendees($id);
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $details->event_id . ".csv"
        );
        $columns = array('Name','Email','Contact Number','City','Province','Applying For','Date Attended','Confirmed By');

        $callback = function() use($attendees, $columns) {
            $file = fopen('php://output', 'wb');
            fputcsv($file, $columns);

            foreach ($attendees as $a) {
                $row = [
                    $a->firstname . ' ' . $a->lastname,
                    $a->email,
                    $a->contact_no,
                    $a->municipality,
                    $a->province,
                    $a->applying_for,
                    $a->date_attended,
                    $a->confirmed_by
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
