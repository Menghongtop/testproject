<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DB;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function showLogin(){
        return view ('Admin.Login');
    }
    public function userLogin(Request $rq){
        // $email = $rq->input('email');
        // $password = $rq->input('password');

        $test = $rq->only('email', 'password'); 

        if (Auth::attempt($test)) {
            $rq->session()->regenerate(); 
            return redirect('Dashboard');
        } else {
            $rq->session()->flash('status', 'Invalid email or password');
            return redirect('login');
        }
}

        public function Logout(){
            Auth::Logout();
            return redirect('/login');
        }
        public function register(){
            return ('Admin.register');
        }
        function input(Request $r){
            $r->validate ([
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
            ]);
            $data = [
                'name' =>$r->name,
                'email' =>$r->email,
                'password' =>$r->password
            ];
            $result = User::create($data);
            if($result){
                session()->flash('success', 'Insert successfully');
                return redirect('login');
            }
            else{
                return redirect('register')->with('error', 'cannot insert');
            }

        }


    
    }


        

    

