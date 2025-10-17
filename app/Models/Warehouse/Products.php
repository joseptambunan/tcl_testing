<?php

namespace App\Models\Warehouse;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = "products";

    protected $fillable = ["warehouse_id","location_id","name","quantity","expired_date","created_by","updated_by","confirm_by","confirm_date"];

    public function is_validate($quantity){
        $data = array(
            "location_id" => $this->location_id,
            "is_expired" => false,
            "latest_stock" => $this->quantity
        );

        if ( $this->expired_date <= date("Y-m-d 23:59:59")){
            $data['is_expired'] = true;
        }

        $data['latest_stock'] = $this->quantity - $quantity;
        if ( $data['latest_stock'] <= 0 ){
            $data['location_id'] = null;
        }

        return $data;
    }

    public function warehouse(){
        return $this->belongsTo("App\Models\Warehouse\Warehouses","warehouse_id");
    }

    public function location(){
        return $this->belongsTo("App\Models\Warehouse\Locations","location_id");
    }
}
