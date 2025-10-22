<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Cotch;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    public function index()
    {
        $users = User::all();
        $cotchs = Cotch::all();
        $messages = Message::all();
        return view("admin.index", compact('users', 'cotchs', 'messages'));
    }
}
