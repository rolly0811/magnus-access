<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VirtualEventRoom extends Model
{
    public function users() {
        return $this->hasMany(User::class, 'id', 'applicant_user_id');
    }
}
