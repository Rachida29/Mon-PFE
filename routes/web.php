<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Connexion;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CotchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|

Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/', function () {
    return view('home');
});
Route::resource('/login',Connexion::class);


Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost']);
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost']);
});
//Route::get('/connecter',[Connexion::class, 'connecter'])->name('connecter');
Route::get('/connecter',[CotchController::class, 'connecter'])->name('connecter');

Route::get('/basic',[Connexion::class ,'basic'])->name('basic');
Route::get('/admuscle',[Connexion::class ,'admuscle'])->name('admuscle');
Route::get('/newgym',[Connexion::class ,'newgym'])->name('newgym');
Route::get('/basicMuscle',[Connexion::class ,'basicMuscle'])->name('basicMuscle');
Route::get('/yoga',[Connexion::class ,'yoga'])->name('yoga');
Route::get('/musculation',[Connexion::class ,'musculation'])->name('musculation');


    Route::get('/menu', [UserController::class, 'menu'])->name('menu');
    Route::post('/menu', [UserController::class, 'loginPost']);

/*
Route::get('/menu', function () {
    return view('menu');
});


*/
Route::resource('/cotchs',CotchController::class);
Route::get('/create',[CotchController::class,'create'])->name('create');
Route::delete('cotchs/{cotch}', [CotchController::class, 'destroy'])->name('cotchs.destroy');



Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/addmin', [AdminController::class, 'index'])->name('admin.index');

Route::resource('messages', MessageController::class);



Route::resource('cotchs', CotchController::class);


Route::middleware('auth')->group(function(){
    Route::get('/my-account',[AuthController::class,'index'])->name('index');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth','auth.admin'])->group(function(){
    Route::get('/addmin',[AdminController::class,'index'])->name('admin.index');
});