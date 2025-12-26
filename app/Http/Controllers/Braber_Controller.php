<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Braber_Controller extends Controller
{
    public function index(){
        return view('frontend.Home');
    }
    public function about(){
        return view('frontend.About');
    }
    public function service(){
        return view('frontend.Service');
    }
    public function blog(){
        return view('frontend.Blog');
    }
    public function pricing(){
        return view('frontend.Pricing');
    }
    public function contact(){
        return view('frontend.Contact');
    }
}