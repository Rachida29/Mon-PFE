<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $messages = Message::all(); // Récupère tous les messages
        return view('messages.index', compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('messages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
     public function store(Request $request)
     {
         $request->validate([
             'nom' => 'required',
             'email' => 'required|email',
             'telephone'=>'required',
             'sujet' => 'required',
             'message' => 'required',
         ]);
 
         $message = new Message();
         $message->nom = $request->input('nom');
         $message->email = $request->input('email');
         $message->telephone = $request->input('telephone');
         $message->sujet = $request->input('sujet');
         $message->message = $request->input('message');
         $message->save();
 
         return redirect()->route('connecter');
     }
   
}