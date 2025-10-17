<?php

namespace App\Services;
use Illuminate\Support\Facades\Log;
use App\Helper\Tcl;
use App\Models\Warehouse\Warehouses;
use App\Models\Warehouse\Locations;
use App\Models\Warehouse\Products;

class MasterServices {

	public static function getWarehouse(){
		try {
			$data = Warehouses::get();
			$response['status'] = 200;
			$response['data'] = $data;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_WAREHOUSE] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function submitWarehouse($request, $user){
		try {

			$warehouse = new Warehouses;
			$warehouse->name = $request->name;
			$warehouse->created_by = $user['data']->detail->user_id;
			$warehouse->save();

			$response['status'] = 200;
			$response['data'] = $warehouse;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_WAREHOUSE] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function getLocation(){
		try {
			$data = Locations::get();
			$response['status'] = 200;
			$response['data'] = $data;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_LOCATION] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function submitLocation($request, $user){
		try {

			$location = new Locations;
			$location->name = $request->name;
			$location->created_by = $user['data']->detail->user_id;
			$location->save();

			$response['status'] = 200;
			$response['data'] = $location;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][SUBMIT_LOCATION] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function submitProduct($request, $user ){
		try {

			$product = new Products;
			$product->name = $request->name;
			$product->quantity = $request->quantity;
			$product->warehouse_id = $request->warehouse_id;
			$product->expired_date = $request->expired_date;
			$product->created_by = $user['data']->detail->user_id;
			$product->save();

			$response['status'] = 200;
			$response['data'] = $product;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][SUBMIT_PRODUCT] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function getProduct($request){
		try {
			$product = Products::find($request->productId);
			$response['status'] = 200;
			$response['data'] = $product;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_PRODUCT] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function getLocationAssist($request){
		try {
			$locationId = null;
			$location = Locations::orderBy("id")->get();
			foreach ( $location as $key => $value ){
				if ( $value->product == "" ){
					$locationId = $value->id;
		    		$response['data'] = $locationId;
					$response['status'] = 200;
					return $response;
				}
			}

		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_PRODUCT] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function confirmProduct($request, $user){
		try {
			$location = MasterServices::getLocationAssist($request);
			$product = Products::find($request->productId);
			$product->confirm_by =  $user['data']->detail->user_id;
			$product->confirm_at = date("Y-m-d H:i:s");
			$product->location_id = $location['data'];
			$product->save();

			$response['status'] = 200;
			$response['data'] = $product;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_PRODUCT] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function stock($request, $user){
		try {
			$checkProduct = Products::find($request->productId);
			$validate = $checkProduct->is_validate($request->quantity);

			if ( $validate['is_expired'] == false ){
				$product = Products::find($request->productId);
				$product->quantity = $validate['latest_stock'];
				$product->updated_at =  date("Y-m-d H:i:s");
				$product->updated_by = $user['data']->detail->user_id;
				$product->location_id = $validate['location_id'];
				$product->save();
				$response['data'] = $product;
			}else{
				$response['data'] = false;
			}

			$response['status'] = 200;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_PRODUCT] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	public static function getAllStock(){
		try {
			$product = Products::orderBy("expired_date")->get();
			foreach ( $product as $key => $value ){
				$value['warehouse'] = $value->warehouse;
				$value['location'] = $value->location;
				$value['btnLocation'] = "";
				$value['locationName'] = "";
				if ( $value->location == "" ){
					$value['btnLocation'] = "<button onclick='setLocation(" . $value->id .")' class='btn btn-warning'>Set Lokasi</button>";
				}else{
					$value['locationName'] = $value->location->name;
				}
			}
			$response['status'] = 200;
			$response['data'] = $product;
		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][GET_STOCK] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}
}

?>