<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApplicantExperience extends Model
{
    //
    public $timestamps = false;

    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}
