<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Model;

class GroupModules extends Model
{
    protected $table = "group_modules";

    protected $fillable = ["group_id","created","read","updated","deleted","created_by"];

    public function modules(){
        return $this->belongsTo("App\Models\Member\Modules","modules_id");
    }
}
