<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Model;

class UserGroup extends Model
{

    protected $table = "user_groups";

    protected $fillable = ["user_id","group_id","created_by"];

    public function users(){
        return $this->hasMany("App\Models\User","user_id");
    }

    public function group(){
        return $this->belongsTo("App\Models\Member\GroupModules","group_id");
    }
}
