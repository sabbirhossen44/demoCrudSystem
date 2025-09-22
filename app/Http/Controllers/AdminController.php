<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //For Authorization (ei function ta use korechi muloto login chara jate kew enter korte na pare ei jonno)
    public function __construct(){
        $this-> middleware('auth');
    }
    public function index() {
       return view('admin.dashboard.home');
    }
}
