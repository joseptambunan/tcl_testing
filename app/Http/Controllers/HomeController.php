<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(){

    }

    public function index(){
        return view("index");
    }

    public function warehouse(){
        return view("warehouse");
    }

    public function product(){
        return view("index");
    }

    public function putAway(){
        return view("putaway");
    }
}
