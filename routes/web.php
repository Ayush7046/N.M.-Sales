<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\crudcontroller;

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
//     return view('index');
// });
// Route::view('index', function () {
//     return view('index');
// });
Route::view('index','index');
Route::view('/','index')->name('index');
Route::view('service','service')->name('service');
Route::view('about','about')->name('about');
Route::get('waterproofing',[crudcontroller::class,'showsunanda'])->name('waterproofing');
Route::get('electronicscale',[crudcontroller::class,'showntech'])->name('electronicscale');
Route::get('cement',[crudcontroller::class,'showaditya'])->name('cement');
Route::get('countingmachine',[crudcontroller::class,'showmaxsell'])->name('countingmachine');
Route::get('accblocks',[crudcontroller::class,'showwonder'])->name('accblocks');
Route::get('cctv',[crudcontroller::class,'showntech'])->name('cctv');


// login logout routes //

Route::get('login-form',[logincontroller::class,'login_form'])->name('login.form');
Route::post('login-functionality',[loginController::class,'login_functionality'])->name('login.functionality');
Route::group(['middleware'=>'admin'],function(){
    Route::get('logout',[loginController::class,'logoutadmin'])->name('logoutadmin');
    Route::get('dashboard',[loginController::class,'dashboard'])->name('dashboard');

    //showing pages

    Route::view('adminaditya','adminaditya')->name('aaditya');
    Route::view('adminmaxsell','adminmaxsell')->name('amaxsell');
    Route::view('admincontech','admincontech')->name('acontech');
    Route::view('adminntech','adminntech')->name('antech');
    Route::view('adminsunanda','adminsunanda')->name('asunanda');
    Route::view('adminwonder','adminwonder')->name('awonder');
    
    // storing in database

    Route::post('adminsunanda',[crudcontroller::class,'storesunanda'])->name('stsunanda');
    Route::post('adminwonder',[crudcontroller::class,'storewonder'])->name('stwonder');
    Route::post('admincontech',[crudcontroller::class,'storecontech'])->name('stcontech');
    Route::post('adminntech',[crudcontroller::class,'storentech'])->name('stntech');
    Route::post('adminmaxsell',[crudcontroller::class,'storemaxsell'])->name('stmaxsell');
    Route::post('adminaditya',[crudcontroller::class,'storeaditya'])->name('staditya');

    // yajra datatables

    Route::get('sunandadata',[crudcontroller::class,'adminshowsunanda'])->name('as_sunanda');
    Route::get('ntechdata',[crudcontroller::class,'adminshowntech'])->name('as_ntech');
    Route::get('contechdata',[crudcontroller::class,'adminshowcontech'])->name('as_contech');
    Route::get('maxselldata',[crudcontroller::class,'adminshowmaxsell'])->name('as_maxsell');
    Route::get('adityadata',[crudcontroller::class,'adminshowaditya'])->name('as_aditya');
    Route::get('wonderdata',[crudcontroller::class,'adminshowwonder'])->name('as_wonder');

    // delete yajra record

    Route::get('sunandadelete/{id}',[crudcontroller::class,'sunandadelete'])->name('sunandadelete');
    Route::get('contechdelete/{id}',[crudcontroller::class,'contechdelete'])->name('contechdelete');
    Route::get('ntechdelete/{id}',[crudcontroller::class,'ntechdelete'])->name('ntechdelete');
    Route::get('maxselldelete/{id}',[crudcontroller::class,'maxselldelete'])->name('maxselldelete');
    Route::get('adityadelete/{id}',[crudcontroller::class,'adityadelete'])->name('adityadelete');
    Route::get('wonderdelete/{id}',[crudcontroller::class,'wonderdelete'])->name('wonderdelete');

});
Auth::routes();



