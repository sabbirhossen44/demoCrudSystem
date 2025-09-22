<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
         //For authorization/validation
    public function __construct() {
        $this->middleware('auth');
        
    }
    public function index()  {
        return view('admin.income.category.all');
    }
      public function add()  {
        return view('admin.income.category.add');
    }
      public function view()  {
        return view('admin.income.category.view');
    }
       public function edit()  {
        return view('admin.income.category.edit');
    }
      public function insert()  {
        
    }
      public function softdelete()  {
        
    }
      public function restore()  {
        
    }
      public function delete()  {
        
    }
}
