<?php

namespace App\Services;
use App\User;
use App\Applicant;
use App\ApplicantPresentAddress;
use DateTime;
use DB;
class ApplicantService {
    public function getApplicantByEmail($email) {
        // $applicant = User::where('email', $email)->where('account_type', 'applicant');
        $applicant = DB::table('applicants as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->leftJoin('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->selectRaw('u.id, u.status, u.email, u.contact_no, a.firstname, a.lastname, a.applying_for, a.highest_educational_level, a.sex, ad.barangay, ad.municipality, ad.province, a.resume')
            ->where('u.email', $email);
        
        return $applicant->first();
    }

    public function getApplicantByUserId($id) {
        $applicant = DB::table('applicants as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->join('applicant_present_addresses as ad', 'ad.applicant_id', '=', 'a.id')
            ->selectRaw('u.id, u.status, u.email, u.contact_no, a.firstname, a.lastname, a.applying_for, a.highest_educational_level, a.sex, ad.barangay, ad.municipality, ad.province')
            ->where('u.id', $id);
        
        return $applicant->first();
    }

    public function saveApplicant($data) {
        
        $user = new User();
        $user->email = $data->email;
        $user->contact_no = $data->contact_no;
        $user->name = $data->firstname . ' ' . $data->lastname;
        $user->activation_token = md5($user->email . ':' . date('YmdHis'));
        $user->account_type = 'applicant';
        if($data->activate_account) {
            $user->password = bcrypt($data->password);
            $user->status = 'Active';
        }
        else {
            $user->status = 'Not-Active';
        }
        
        $user->save();

        $applicant = new Applicant();
        $applicant->user_id = $user->id;
        $applicant->firstname = $data->firstname;
        $applicant->lastname = $data->lastname;
        $applicant->primary_mobile = $data->contact_no;
        $applicant->applying_for = $data->applying_for;
        $applicant->highest_educational_level = $data->highest_educational_level;
        $applicant->sex = $data->sex;
        $applicant->save();

        $address = new ApplicantPresentAddress();
        $address->applicant_id = $applicant->id;
        $address->barangay = $data->barangay;
        $address->municipality = $data->municipality;
        $address->province = $data->province;
        $address->save();


        return $this->getApplicantByUserId($user->id);
    }

    public static function calculateAge($birthdate) {
        // Create DateTime object for the birthday
        $birthdate = new DateTime($birthdate);
        // Create DateTime object for the current date
        $today = new DateTime('today');
        // Calculate the difference
        $age = $birthdate->diff($today)->y;
        return $age;
    }

    public static function getDialects($applicant) {
        $dialects = [];
        if(isset($applicant->tagalog) && $applicant->tagalog) {
            $dialects[] = 'tagalog';
        }
        if(isset($applicant->ilocano) && $applicant->ilocano) {
            $dialects[] = 'ilocano';
        }
        if(isset($applicant->ilonggo) && $applicant->ilonggo) {
            $dialects[] = 'ilonggo';
        }
        if(isset($applicant->bikol) && $applicant->bikol) {
            $dialects[] = 'bikol';
        }
        if(isset($applicant->specify) && $applicant->specify) {
            $dialects[] = $applicant->specify;
        }

        if(count($dialects)) {
            return implode(', ', $dialects);
        }

        return '';
    }

    public static function getDisabilities($applicant) {
        $dis = [];
        if(isset($applicant->visual) && $applicant->visual) {
            $dis[] = 'visual';
        }
        if(isset($applicant->hearing) && $applicant->hearing) {
            $dis[] = 'hearing';
        }
        if(isset($applicant->speech) && $applicant->speech) {
            $dis[] = 'speech';
        }
        if(isset($applicant->physical) && $applicant->physical) {
            $dis[] = 'physical';
        }
        if(isset($applicant->specify) && $applicant->specify) {
            $dis[] = $applicant->specify;
        }

        if(count($dis)) {
            return implode(', ', $dis);
        }

        return '';

    }

    public static function getLanguages($applicant) {
        $lang = [];
        if(isset($applicant->ielts) && $applicant->ielts) {
            $lang[] = 'ielts';
        }
        if(isset($applicant->toefl) && $applicant->toefl) {
            $lang[] = 'toefl';
        }
        if(isset($applicant->tocfl) && $applicant->tocfl) {
            $lang[] = 'tocfl';
        }
        if(isset($applicant->jlpt) && $applicant->jlpt) {
            $lang[] = 'jlpt';
        }
        if(isset($applicant->topic) && $applicant->topic) {
            $lang[] = 'topic';
        }
        if(isset($applicant->specify) && $applicant->specify) {
            $lang[] = $applicant->specify;
        }

        if(count($lang)) {
            return implode(', ', $lang);
        }

        return '';
    }

    public static function getCenturySkills($applicant) {
        $skills = [];
        if($applicant->innovation) {
            $skills[] = 'Innovation';
        }
        if($applicant->teamwork) {
            $skills[] = 'Teamwork';
        }
        if($applicant->multitasking) {
            $skills[] = 'Multitasking';
        }
        if($applicant->work_ethics) {
            $skills[] = 'Work Ethics';
        }
        if($applicant->self_motivation) {
            $skills[] = 'Self Motivation';
        }
        if($applicant->creative_problem_solving) {
            $skills[] = 'Creative Problem Solving';
        }
        if($applicant->critical_thinking) {
            $skills[] = 'Critical Thinking';
        }
        if($applicant->decision_making) {
            $skills[] = 'Decision Making';
        }
        if($applicant->stress_tolerance) {
            $skills[] = 'Stress Tolerance';
        }
        if($applicant->planning_organizing) {
            $skills[] = 'Planning and Organizing';
        }
        if($applicant->social_perceptiveness) {
            $skills[] = 'Social Perceptiveness';
        }
        if($applicant->english_functional_skill) {
            $skills[] = 'English Functional Skill';
        }
        if($applicant->english_comprehension) {
            $skills[] = 'English Comprehension';
        }
        if($applicant->math_functional_skill) {
            $skills[] = 'Math Functional Skill';
        }

        if(count($skills)) {
            return implode(', ', $skills);
        }

        return '';
    }

    public static function getTechnicalSkills($applicant) {
        // carpentry
        // masonry
        // welding
        // auto_mechanic
        // plumbing
        // driving
        // gardening
        // tailoring
        // photography
        // hairdressing
        // cooking
        // baking
        // others
        // specify

        $skills = [];
        if($applicant->carpentry) {
            $skills[] = 'Carpentry';
        }
        if($applicant->masonry) {
            $skills[] = 'Masonry';
        }
        if($applicant->welding) {
            $skills[] = 'Welding';
        }
        if($applicant->auto_mechanic) {
            $skills[] = 'Auto Mechanic';
        }
        if($applicant->plumbing) {
            $skills[] = 'Plumbing';
        }
        if($applicant->driving) {
            $skills[] = 'Driving';
        }
        if($applicant->gardening) {
            $skills[] = 'Gardening';
        }
        if($applicant->tailoring) {
            $skills[] = 'Tailoring';
        }
        if($applicant->photography) {
            $skills[] = 'Photography';
        }
        if($applicant->hairdressing) {
            $skills[] = 'Hairdressing';
        }
        if($applicant->cooking) {
            $skills[] = 'Cooking';
        }
        if($applicant->baking) {
            $skills[] = 'Baking';
        }
        if($applicant->specify) {
            $skills[] = $applicant->specify;
        }

        if(count($skills)) {
            return implode(', ', $skills);
        }

        return '';
    }

}