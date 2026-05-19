<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyProjectInfo extends Model
{
    protected $table = 'company_project_info';

    public function project() {
        return $this->belongsTo(CompanyProject::class, 'project_id', 'id');
    }
}
