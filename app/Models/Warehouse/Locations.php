<?php

namespace App\Models\Warehouse;

use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{
    protected $table = "locations";

    protected $fillable = ["name","created_by"];

    public function product(){
        return $this->hasOne("App\Models\Warehouse\Products","location_id");
    }
}
