<?php

namespace App\Services;
use App\Models\User;
use App\Models\Member\Modules;
use App\Models\Member\GroupModules;
use App\Models\Member\UserGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;
use App\Helper\Tcl;

class MemberServices {

	public static function login($request){
		try {
			$credentials = $request->only('email', 'password');
        	if (Auth::attempt($credentials)) {
        		$detail['fullname'] = Auth::user()->name;
        		$detail['email'] = Auth::user()->email;
        		$detail['user_id'] = Auth::user()->id;
        		$detail['modules'] = User::find(Auth::user()->id)->module_list;

        		$data['iss'] = "tcl";
	            $data['iat'] = strtotime(date("Y-m-d H:i:s"));
	            $data['detail'] = $detail;
        		$token = JWT::encode($data, config("jwt.secret"), 'HS256');
				$response['status'] = 200;
	        	$response['access_token'] = $token;

        	}else{
	    		$response['messages'] = "Invalid Login";
	    		$response['status'] = 401;
	    	}

		}catch (\Exception $e) {
			Log::debug("[FATAL_ERROR][LOGIN_USER] : ".$e->getMessage());

			$response['status'] = 500;
		    $response['messages'] = $e->getMessage();
		}

		return $response;
	}

	
    public static function profile($request){
		
        try{
            if ( $request->bearerToken() == null ) {
                $response['status'] = 401;
                $response['message'] = "Unauthorized Request";
            }else{
                $decode = Tcl::decodeJwt($request->bearerToken());
                if ( isset($decode->detail->email)){
                    $response['data'] = $decode;
                    $response['status'] = 200;
                }else{
                    $response['status'] = 401;
                    $response['message'] = "Unauthorized";
                }
            }
        }catch(\Firebase\JWT\ExpiredException $e){
            Log::debug("[FATAL_ERROR][Expired Token]".json_encode($request)." ==> ".$e->getMessage());

            $response['status'] = 401;
            $response['message'] = "Expired Token";
        }catch (\Exception $e) {
            Log::debug("[FATAL_ERROR][Unauthorized Error]".json_encode($request)." ==> ".$e->getMessage());

            $response['status'] = 401;
            $response['message'] = "Unauthorized Error";
        }
        
		return $response;
	}

	public static function logout($request){
        try{
        	Auth::logout();
        	$response['status'] = 200;
        	$response['data'] = false;
        }catch (\Exception $e) {
            Log::debug("[FATAL_ERROR][LOGOUT_ERROR]".$e->getMessage());

            $response['status'] = 401;
            $response['message'] =$e->getMessage();
        }
        
		return $response;
	}

	public static function modules($request){
        try{
        	$data = GroupModules::get();
        	foreach ( $data as $key => $value ){
        		$value['modules'] = $value->modules;
        	}
        	$response['status'] = 200;
        	$response['data'] = $data;
        }catch (\Exception $e) {
            Log::debug("[FATAL_ERROR][GET_MODULES]".$e->getMessage());

            $response['status'] = 401;
            $response['message'] = $e->getMessage();
        }
        
		return $response;
	}

	public static function register($request){
		try{
        	$password = Tcl::defaultPassword();

        	$user = User::updateOrCreate(
                ["name" => $request->username, "email" => $request->email],
                ["password" => Hash::make($password), "created_by" => 1 ]
            );

            $group = UserGroup::updateOrCreate(
                ["user_id" => $user->id, "group_id" => $request->group_id]
            );


	        $data['username'] = $request->email;
	        $data['password'] = $password;

        	$response['status'] = 200;
        	$response['data'] = $data;
        }catch (\Exception $e) {
            Log::debug("[FATAL_ERROR][GET_MODULES]".$e->getMessage());

            $response['status'] = 401;
            $response['message'] = $e->getMessage();
        }
        
		return $response;
	}

    public static function users($request){
        try{
            $data = [];
            $users = User::get();
            foreach ( $users as $key => $value ){
                $detail['name'] = $value->name;
                $detail['email'] = $value->email;
                $detail['modules'] = $value->module_list;
                $data[] = $detail;
            }
            $response['status'] = 200;
            $response['data'] = $data;
        }catch (\Exception $e) {
            Log::debug("[FATAL_ERROR][GET_MODULES]".$e->getMessage());

            $response['status'] = 401;
            $response['message'] = $e->getMessage();
        }
        
        return $response;
    }
}
?>