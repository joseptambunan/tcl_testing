<?php

namespace App\Models\Warehouse;

use Illuminate\Database\Eloquent\Model;

class Warehouses extends Model
{
    protected $table = "warehouses";

    protected $fillable = ["name","created_by"];
}
