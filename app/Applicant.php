<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function experiences() {
        return $this->hasMany(ApplicantExperience::class);
    }

    public function technicalSkills() {
        return $this->hasMany(ApplicantTechnicalSkill::class);
    }
}
