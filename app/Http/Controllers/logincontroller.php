<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class logincontroller extends Controller
{
    //
    public function login_form()
    {
        return view('login-form');
    }

    //todo: admin login functionality
    public function login_functionality(Request $request){
        $request->validate([
            'userid'=>'required',
            'password'=>'required',
        ]);

        if (Auth::guard('admin')->attempt(['userid' => $request->userid, 'password' => $request->password])) {
            return redirect()->route('dashboard');
        }else{
            Session::flash('error-message','Invalid Userid or Password');
            return back();
        }
    }

    public function dashboard()
    {
        return view('dashboard');
    }


    //todo: admin logout functionality
    public function logoutadmin(){
        Auth::guard('admin')->logout();
        return redirect()->route('login.form');
    }
}
