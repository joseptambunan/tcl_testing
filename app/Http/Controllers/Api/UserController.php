<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MemberServices;

class UserController extends Controller
{
    public function login(Request $request){
        $response = MemberServices::login($request);
        return response()->json($response, $response['status']);
    }

    public function profile(Request $request){
        $response = MemberServices::profile($request);
        return response()->json($response, $response['status']);
    }

    public function modules(Request $request){
        $response = MemberServices::modules($request);
        return response()->json($response, $response['status']);
    }

    public function register(Request $request){
        $response = MemberServices::register($request);
        return response()->json($response, $response['status']);
    }

    public function logout(Request $request){
        $response = MemberServices::logout($request);
        return response()->json($response, $response['status']);
    }

    public function users(Request $request){
        $response = MemberServices::users($request);
        return response()->json($response, $response['status']);
    }
}
