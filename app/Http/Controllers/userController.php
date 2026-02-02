<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Users;


class userController extends Controller
{
    public function addUser(){
        return view('admin.user.adduser');
    }
    public function editUser(){
        return view('admin.user.edituser');

    }public function listUser(){
        return view('admin.user.list');

    }public function deleteUser(){
        return view('admin.user.deleteuser');
    }
    public function Dashboard(){
        return view('Dashboard.Dashboard');
    }

    public function Dash(){
        return view('Dashboard.Dash');
    }


    public function User(){
        $users = Users::all();
        return view('Admin.user',compact('users'));
    }
}
