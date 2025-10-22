<?php
 
 namespace App\Http\Controllers;

 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Auth;
 use App\Http\Controllers\Controller;
 use App\Models\User;

 
 class UserController extends Controller
 {
    public function index()
    {
        // Récupérer tous les utilisateurs
        $users = User::all();
        // Passer les utilisateurs à la vue
        return view('users.index', compact('users'));
    }
     public function menu()
     {
        return view('admin.menu');
     }
     public function loginPost(Request $request)
     {
         $request->validate([
             'email' => 'required|email',
             'password' => 'required',
         ]);
     
         if (Auth::attempt($request->only('email', 'password'))) {
             return redirect()->intended('menu');
         }
     
         return back()->withErrors([
             'credentials' => 'Les informations d\'identification fournies ne correspondent pas.',
         ])->withInput();
     }
 }