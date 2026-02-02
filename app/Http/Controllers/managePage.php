<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class managePage extends Controller
{
    public function showHome(){
        return view('home');//open home.blade,php
    }
    public function showAbout(){
        return view('about');
    }



    public function addUser(){
        return view('admin.users.adduser');
    }
    public function editUser(){
        return view('admin.users.adduser');

    }public function listUser(){
        return view('admin.users.adduser');

    }public function deleteUser(){
        return view('admin.users.adduser');
    }


    
}
