<?php

namespace App\Services;

use App\VirtualEvent;
use App\EventVisitor;
use DB;

class VirtualEventService {
    public function getMegaJobFairEvents($status = null) {
        $mega_events = VirtualEvent::orderBy('start_date', 'ASC')->where('event_type', 1);
        if($status) {
            if($status  == 'active') {
                $mega_events->where('end_date', '>=', date('Y-m-d'));
            }
            else {
                $mega_events->where('end_date', '<', date('Y-m-d'));
            }
        }

        return $mega_events->get();
    }

    public function getExclusiveEvents($status = null) {
        $exclusive_events = DB::table('virtual_events as e')
            ->leftJoin('company_projects as p', 'p.event_id', '=', 'e.id')
            ->leftJoin('companies as c', 'c.id', '=', 'p.company_id')
            ->selectRaw('e.*, p.id as project_id, c.company_name')
            ->where('e.event_type', 2);

        if($status) {
            if ($status == 'active') {
                $exclusive_events->where('end_date', '>=', date('Y-m-d'));
            }
            elseif ($status == 'expired'){
                $exclusive_events->where('end_date', '<', date('Y-m-d'));
            }
        }

        return $exclusive_events->get();
    }

    public function checkVisit($user_id, $event_id) {
        $visit = EventVisitor::where('user_id', $user_id)->where('virtual_event_id', $event_id);

        return $visit->first();
    }

    public function saveUserVisit($user_id, $event_id) {
        $visit = $this->checkVisit($user_id, $event_id);
        if(is_object($visit)) {
            return $visit;
        }

        $visit = new EventVisitor();
        $visit->user_id = $user_id;
        $visit->virtual_event_id = $event_id;
        $visit->save();

        return $visit;
    }

    public function getEventDetails($event_id) {
        $event = VirtualEvent::find($event_id);

        return $event;
    }

    public function getAttendees($event_id) {
        $attendees = DB::table('event_visitors as v')
            ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
            ->leftJoin('applicants as a', 'a.user_id', '=', 'u.id')
            ->join('applicant_present_addresses as ad', 'a.id', '=', 'ad.applicant_id')
            ->selectRaw('a.*, u.email, u.contact_no, ad.municipality, ad.province, v.date_attended, v.confirmed_by')
            ->where('v.went', 1)
            ->where('v.virtual_event_id', $event_id);

        return $attendees->get();
    }

    public static function getParticipantQuery($id) {
        return DB::table('event_visitors as v')
            ->leftJoin('virtual_event_rooms as r', 'r.applicant_user_id', '=', 'v.user_id')
            ->leftJoin('users as u', 'u.id', '=', 'r.applicant_user_id')
            ->leftJoin('applicants AS a', 'a.user_id', '=', 'u.id')
            ->select('v.id')
            ->where('v.virtual_event_id', $id);
    }

    public static function getRegisteredAttendeesQuery($id) {
        return DB::table('event_visitors as v')
            ->leftJoin('users as u', 'u.id', '=', 'v.user_id')
            ->leftJoin('applicants AS a', 'a.user_id', '=', 'u.id')
            ->select('v.id')
            ->where('v.virtual_event_id', $id);
    }

    public static function getParticipantsByStatusAndGender($id, $status = [], $gender = null) {
        return self::getParticipantQuery($id)
            ->where('v.went', 1)
            ->where('r.applicant_in', 1)
            ->when($gender, function ($query, $gender) {
                return $query->where('a.sex', $gender);
            })
            ->when(is_null($gender), function ($query, $gender) {
                return $query->whereNull('a.sex');
            })
            ->when(!empty($status), function ($query) use ($status) {
                return $query->whereIn('r.final_status', $status);
            })
            ->count();
    }
    public static function getRegisteredAttendeesByGender($id, $gender = null) {
        return self::getRegisteredAttendeesQuery($id)
            ->where('v.went', 1)
            ->where('a.sex', $gender)
            ->count();
    }

    public static function eventParticipantResultSummary($id) {
        $summary = [
            'registered' => [
                'male' => self::getRegisteredAttendeesByGender($id, 'Male'),
                'female' => self::getRegisteredAttendeesByGender($id, 'Female'),
                'nogender' => self::getRegisteredAttendeesByGender($id, null)
            ],
            'qualified' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['Qualified'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['Qualified'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['Qualified'], null)
            ],
            'not_qualified' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['Failed', 'Not qualified'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['Failed', 'Not qualified'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['Failed', 'Not qualified'], null)
            ],
            'near_hire' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['On-Process', 'Shortlisted', 'Shortlisted/Near Hire'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['On-Process', 'Shortlisted', 'Shortlisted/Near Hire'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['On-Process', 'Shortlisted', 'Shortlisted/Near Hire'], null)
            ],
            'hots' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['HOTS'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['HOTS'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['HOTS'], null)
            ],
            'mismatched' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['Mismatch'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['Mismatch'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['Mismatch'], null)
            ],
            'placed' => [ //Hired
                'male' => self::getParticipantsByStatusAndGender($id, ['Hired'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['Hired'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['Hired'], null)
            ],
            'withdrawn' => [
                'male' => self::getParticipantsByStatusAndGender($id, ['Withdrawn'], 'Male'),
                'female' => self::getParticipantsByStatusAndGender($id, ['Withdrawn'], 'Female'),
                'nogender' => self::getParticipantsByStatusAndGender($id, ['Withdrawn'], null)
            ]
        ];

        return $summary;
    }
}