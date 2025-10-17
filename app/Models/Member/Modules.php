<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Model;

class Modules extends Model
{
    protected $table = "modules";

    protected $fillable = ["name","created_by"];

    public function groups(){
        return $this->hasMany("App\Models\Member\GroupModules","modules_id");
    }
}
