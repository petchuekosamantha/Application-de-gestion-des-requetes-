<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UseHistoryController extends Controller
{
    public function index(){
        return view('users-history');
    }
}
