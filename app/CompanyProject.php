<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyProject extends Model
{
    public function company() {
        return $this->belongsTo(Company::class);
    }
    public function projectInfo() {
        return $this->hasOne(CompanyProjectInfo::class, 'project_id', 'id');
    }
}
