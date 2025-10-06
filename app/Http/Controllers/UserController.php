<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
class UserController extends Controller
{
    //Edite Profile 
    function edit_profile(){
        return view("backend.user.edite_profile");
    }

    // Update Profile
      function update_profile(Request $request)
    {
        // শুধু টেস্ট করার জন্য
        dd($request->all());
    }
}
