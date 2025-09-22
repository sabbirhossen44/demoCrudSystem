<?php

namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('frontend.index');
    }
    public function income(){
        $categories = IncomeCategory::where('in_cate_status' , 1) ->latest('in_cate_id') ->get();
        return view('frontend.income', compact('categories'));
    }
    public function contact(){
        return view('frontend.contact');
    }

}