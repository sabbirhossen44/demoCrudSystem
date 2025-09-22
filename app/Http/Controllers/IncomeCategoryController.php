<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\IncomeCategory;
use Carbon\Carbon;
use Session;
use Auth;

class IncomeCategoryController extends Controller
{
        //For authorization/validation code start
    public function __construct() {
        $this->middleware('auth');
        
    }
    //For authorization/validation code end


    // // database to form e data tule anar jonno 1st  format code start (eta sob data tule ane kono order follow kore na)
    // public function index()  {
    //     $allData= IncomeCategory::all();
    //     return view('admin.income.category.all',compact('allData'));
    // }

    //  // database to form e data tule anar jonno 2nd  format  (eta sob data anbe but decending order e dekhabe but jader status 0 oder taw show korabe)
    // public function index()  {
    //     $allData= IncomeCategory::orderby('in_cate_id','DESC')->get();
    //     return view('admin.income.category.all',compact('allData'));
    // }

    //      // database to form e data tule anar jonno 3rd format  (eta oi sob data anbe jader status 1 and decending order e dekhabe)
    public function index()  {
        $allData= IncomeCategory::where('in_cate_status',1)->orderby('in_cate_id','DESC')->get();
        return view('admin.income.category.all',compact('allData'));
    }

     // database to form e data tule anar jonno code end

     //
      public function add()  {
        return view('admin.income.category.add');
    }

    // //id dore tule ananr jonno start code method 1
    //   public function view($id)  {
    //     $data= IncomeCategory::where('in_cate_status',1)->where('in_cate_id',$id)->firstorFail();
    //     return view('admin.income.category.view',compact('data'));
    // }
    // //id dore tule ananr jonno code end

    // //id dore tule ananr jonno code method 2 (eta te in_cate_id ke model(IncomeCategory.php) e jai protected korte hb)
    //  public function view($id)  {
    //     $data= IncomeCategory::where('in_cate_status',1)->findorFail($id);
    //     return view('admin.income.category.view',compact('data'));
    // }
    // //id dore tule ananr jonno code end

        //slug dore tule ananr jonno start code method 3
      public function view($slug)  {
        $data= IncomeCategory::where('in_cate_status',1)->where('in_cate_slug',$slug)->firstorFail();
        return view('admin.income.category.view',compact('data'));
    }
    //slug dore tule ananr jonno code end


  
    // //form to database insert method 1: using $_POST code start 
    //   public function insert()  {
    //     IncomeCategory::insert([
    //     'in_cate_name'=> $_POST['name'],
    //     'in_cate_remarks'=> $_POST['remarks'],
    // ]);


    //         //form to database insert method 2: using Request 1st formate
    //   public function insert(Request $request)  {
    //     IncomeCategory::insert([
    //     'in_cate_name'=> $request->name,
    //     'in_cate_remarks'=> $request->remarks,
    // ]);
        
    
    //     //form to database insert method 2: using Request 2nd formate
    //   public function insert(Request $request)  {
    //     IncomeCategory::insert([
    //     'in_cate_name'=> $request['name'],
    //     'in_cate_remarks'=> $request['remarks'],
    // ]);
      
    // }

            //form to database insert method 3: using Request 3rd formate, created time dekhabe,and slug create hbe
      public function insert(Request $request)  {
        $this->validate($request,[
                'name' => 'required|max:50|unique:income_categories,in_cate_name',
                
        ],[
          //custome message create
               'name.required'=> 'Please Enter Income Category Name',
              //  'name.max'=> 'max 50 charcater'

        ]);
        // $slug='IC'.uniqid(20); ////database e slug create kore
        $slug = Str::slug($request['name'], '-'); //developer custome slug
        $creator=Auth::user()->id;
        $insert=IncomeCategory::insert([
        'in_cate_name'=> $request['name'],
        'in_cate_remarks'=> $request['remarks'],
        'in_cate_creator'=> $creator,
        'in_cate_slug'=> $slug,
        'created_at' => Carbon::now()->toDateTimeString(),
    ]);

    if ($insert) {
      Session::flash('success',"Sucessfully add income category information");
      return redirect('/dashboard/income/category/add');
    }else{
      Session::flash('error',"Operation faild!");
      return redirect('/dashboard/income/category/add');
    }
      
    }
     // //form to database insert method  code start  
     public function edit($slug)  {
      $data= IncomeCategory::where('in_cate_status',1)->where('in_cate_slug',$slug)->firstorFail();
        return view('admin.income.category.edit',compact('data'));
    }

     //
      public function update(Request $request)  {
      $id=$request['id'];
          $this->validate($request,[
                'name' => 'required|max:50|unique:income_categories,in_cate_name,'.$id.',in_cate_id',
                
        ],[
          //custome message create
               'name.required'=> 'Please Enter Income Category Name',
              //  'name.max'=> 'max 50 charcater'

        ]);
        $slug = Str::slug($request['name'], '-'); //developer custome slug
        $editor=Auth::user()->id;
        $update=IncomeCategory::where('in_cate_status',1)->where('in_cate_id',$id)->update([
        'in_cate_name'=> $request['name'],
        'in_cate_remarks'=> $request['remarks'],
        'in_cate_editor'=> $editor,
        'in_cate_slug'=> $slug,
        'updated_at' => Carbon::now()->toDateTimeString(),
    ]);

    if ($update) {
      Session::flash('success',"Sucessfully updated income category information");
      return redirect('/dashboard/income/category/view/'.$slug);
    }else{
      Session::flash('error',"Operation faild!");
      return redirect('/dashboard/income/category/edit/'.$slug);
    }
      
        
    }

      //
      public function softdelete()  {
        
    }
      public function restore()  {
        
    }
      public function delete()  {
        
    }
}
