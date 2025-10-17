<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Model;

class Groups extends Model
{
    protected $table = "groups";

    protected $fillable = ["name","created_by"];

    public function modules(){
        return $this->hasMany("App\Models\Member\GroupModules","group_id");
    }

    public function user_group(){
        return $this->hasMany("App\Models\Member\UserGroup","group_id");
    }
}
