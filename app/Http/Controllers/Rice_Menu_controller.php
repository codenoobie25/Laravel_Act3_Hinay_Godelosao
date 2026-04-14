<?php

namespace App\Http\Controllers;

use App\Models\Rice_Menu_Management_System;

use Illuminate\Http\Request;

class Rice_Menu_controller extends Controller
{
    public function index()
    {
        $Rice_Menu = Rice_Menu_Management_System::all();
        return view('Rice_Menu_Management_System', compact('Rice_Menu'));
    }
}
