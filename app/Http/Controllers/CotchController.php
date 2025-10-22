<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cotch;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class CotchController extends Controller
{
    public function connecter()  {
        $cotch = Cotch::all();
        return view('connecter', compact('cotch'));   
    }

    public function index()
    {
        $cotch = Cotch::all(); // Récupérez tous les cotchs depuis votre modèle
        return view('cotchs.index', compact('cotch'));
    }

    public function create()
    {
        return view('cotchs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'telephone'=>'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
        }

        Cotch::create([
            'nom' => $request->nom,
            'specialite' => $request->specialite,
            'description' => $request->description,
            'telephone' => $request->telephone,
            'photo' => $path,
        ]);

        return redirect()->route('cotchs.index')->with('success', 'Cotch ajouté avec succès.');
    }


    public function edit($id)
    {
        $cotch = Cotch::findOrFail($id); 
        return view('cotchs.edit', compact('cotch')); 
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'telephone'=>'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $cotch = Cotch::findOrFail($id);

        if ($request->hasFile('photo')) {
            // Supprimez l'ancienne photo si elle existe
            if ($cotch->photo && Storage::disk('public')->exists($cotch->photo)) {
                Storage::disk('public')->delete($cotch->photo);
            }
            $path = $request->file('photo')->store('photos', 'public');
        } else {
            $path = $cotch->photo;
        }

        $cotch->update([
            'nom' => $request->nom,
            'specialite' => $request->specialite,
            'description' => $request->description,
            'telephone' => $request->telephone,
            'photo' => $path,
        ]);

        return redirect()->route('cotchs.index')->with('success', 'Cotch mis à jour avec succès.');
    }
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('connecter', compact('user'));
    }

    public function destroy($id)
    {
        $cotch = Cotch::findOrFail($id);
        if ($cotch->photo && Storage::disk('public')->exists($cotch->photo)) {
            Storage::disk('public')->delete($cotch->photo);
        }
        $cotch->delete();
        return redirect()->route('cotchs.index')->with('success', 'Cotch supprimé avec succès.');
    }
}
