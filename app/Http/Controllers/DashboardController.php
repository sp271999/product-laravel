<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('admindashboard');
        }

        return view('dashboard'); // user dashboard
    }

    public function home(){
        return view ('layouts.home');
    }
}


