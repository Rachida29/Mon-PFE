<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Connexion extends Controller
{
    public function connecter()  {
        return view('connecter');   
    }
    public function basic(){
        return view('classes.basic');
    }
    public function admuscle(){
        return view('classes.admuscle');
    }
    public function newgym(){
        return view('classes.newgym');
    }
    public function basicMuscle(){
        return view('classes.basicMuscle');
    }
    public function yoga(){
        return view('classes.yoga');
    }
    public function musculation(){
        return view('classes.musculation');
    }

}
