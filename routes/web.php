<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncomeCategoryController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('frontend.index');
// });

Route::controller(HomeController::class)->group(function(){
    Route::get('/', 'index')->name('home');
    Route::get('/income', 'income')->name('income');
    Route::get('/contact', 'contact')->name('contact');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

//Admin panel Route Start 
Route::get('/dashboard',[AdminController::class,'index']);
//Admin panel Route end 


//user panel Route Start 
Route::get('/dashboard/user',[UserController::class,'index']);
Route::get('/dashboard/user/add',[UserController::class,'add']);
Route::get('/dashboard/user/view',[UserController::class,'view']);
Route::get('/dashboard/user/edit',[UserController::class,'edit']);
Route::post('/dashboard/user/submit',[UserController::class,'insert']);
Route::post('/dashboard/user/update',[UserController::class,'update']);
Route::get('/dashboard/user/softdelete',[UserController::class,'softdelete']);
Route::get('/dashboard/user/restore',[UserController::class,'restore']);
Route::get('/dashboard/user/delete',[UserController::class,'delete']);
//user panel Route end 


//income panel Route Start 
Route::get('/dashboard/income',[IncomeController::class,'index']);
Route::get('/dashboard/income/add',[IncomeController::class,'add']);
Route::get('/dashboard/income/edit',[IncomeController::class,'edit']);
Route::get('/dashboard/income/view',[IncomeController::class,'view']);
Route::post('/dashboard/income/submit',[IncomeController::class,'insert']);
Route::post('/dashboard/income/update',[IncomeController::class,'update']);
Route::get('/dashboard/income/softdelete',[IncomeController::class,'softdelete']);
Route::get('/dashboard/income/restore',[IncomeController::class,'restore']);
Route::get('/dashboard/income/delete',[IncomeController::class,'delete']);
//income panel Route end 

//income category panel Route Start 
Route::get('/dashboard/income/category',[IncomeCategoryController::class,'index']);
Route::get('/dashboard/income/category/add',[IncomeCategoryController::class,'add']);
////jei category ke view korbo tar id number o link e thakbe (note secure)
// Route::get('/dashboard/income/category/view/{id}',[IncomeCategoryController::class,'view']);

////jei category ke view korbo tar slug o link e thakbe ekon (secure)
Route::get('/dashboard/income/category/view/{slug}',[IncomeCategoryController::class,'view']);
Route::post('/dashboard/income/category/submit',[IncomeCategoryController::class,'insert']);
Route::get('/dashboard/income/category/edit/{slug}',[IncomeCategoryController::class,'edit']);
Route::post('/dashboard/income/category/update',[IncomeCategoryController::class,'update']);
Route::get('/dashboard/income/category/softdelete',[IncomeCategoryController::class,'softdelete']);
Route::get('/dashboard/income/category/restore',[IncomeCategoryController::class,'restore']);
Route::get('/dashboard/income/category/delete',[IncomeCategoryController::class,'delete']);
//income category panel Route end 

//expense panel Route Start 
Route::get('/dashboard/expense',[ExpenseController::class,'index']);
Route::get('/dashboard/expense/add',[ExpenseController::class,'add']);
Route::get('/dashboard/expense/edit',[ExpenseController::class,'edit']);
Route::get('/dashboard/expense/view',[ExpenseController::class,'view']);
Route::post('/dashboard/expense/submit',[ExpenseController::class,'insert']);
Route::post('/dashboard/expense/update',[ExpenseController::class,'update']);
Route::get('/dashboard/expense/softdelete',[ExpenseController::class,'softdelete']);
Route::get('/dashboard/expense/restore',[ExpenseController::class,'restore']);
Route::get('/dashboard/expense/delete',[ExpenseController::class,'delete']);
//expense panel Route end 

//expense category panel Route Start 
Route::get('/dashboard/expense/category',[ExpenseCategoryController::class,'index']);
Route::get('/dashboard/expense/category/add',[ExpenseCategoryController::class,'add']);
Route::get('/dashboard/expense/category/view',[ExpenseCategoryController::class,'view']);
Route::get('/dashboard/expense/category/edit',[ExpenseCategoryController::class,'edit']);
Route::post('/dashboard/expense/category/submit',[ExpenseCategoryController::class,'insert']);
Route::post('/dashboard/expense/category/update',[ExpenseCategoryController::class,'update']);
Route::get('/dashboard/expense/category/softdelete',[ExpenseCategoryController::class,'softdelete']);
Route::get('/dashboard/expense/category/restore',[ExpenseCategoryController::class,'restore']);
Route::get('/dashboard/expense/category/delete',[ExpenseCategoryController::class,'delete']);
//expense category panel Route end 

require __DIR__.'/auth.php';
