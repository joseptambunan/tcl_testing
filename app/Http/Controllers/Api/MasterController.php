<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MasterServices;
use App\Services\MemberServices;

class MasterController extends Controller
{
    public function __construct(Request $request){
        $this->user = MemberServices::profile($request);
    }

    public function getWarehouse(Request $request){
        $response = MasterServices::getWarehouse($request);
        return response()->json($response, $response['status']);
    }

    public function submitWarehouse(Request $request){
        $response = MasterServices::submitWarehouse($request, $this->user);
        return response()->json($response, $response['status']);
    }

    public function getLocation(Request $request){
        $response = MasterServices::getLocation($request);
        return response()->json($response, $response['status']);
    }

    public function submitLocation(Request $request){
        $response = MasterServices::submitLocation($request, $this->user);
        return response()->json($response, $response['status']);
    }

    public function submitProduct(Request $request){
        $response = MasterServices::submitProduct($request, $this->user);
        return response()->json($response, $response['status']);
    }

    public function getProduct(Request $request){
        $response = MasterServices::getProduct($request);
        return response()->json($response, $response['status']);
    }

    public function getLocationAssist(Request $request){
        $response = MasterServices::getLocationAssist($request);
        return response()->json($response, $response['status']);
    }

    public function confirmProduct(Request $request){
        $response = MasterServices::confirmProduct($request, $this->user);
        return response()->json($response, $response['status']);
    }

    public function stock(Request $request){
        $response = MasterServices::stock($request, $this->user);
        return response()->json($response, $response['status']);
    }

    public function getAllStock(Request $request){
        $response = MasterServices::getAllStock();
        return response()->json($response, $response['status']);
    }
}
