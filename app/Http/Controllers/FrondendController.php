<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;

class FrondendController extends Controller
{
    //Home
    function index(){
        return view('welcome');
    }

}
