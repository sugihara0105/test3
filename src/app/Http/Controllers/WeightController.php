<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class WeightController extends Controller
{
    public function admin(){
        return view('admin');
    }
    public function register1(){
        return view('register1');
    }
    public function register2(){
        return view('register2');
    }
    public function login(){
        return view('login');
    }
}
