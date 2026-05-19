<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    
    // // Affichage
    // afficher toutes les techniciens.
    public function index()
    {
        if(Technicien::count('id') == 0) return view('techniciens.create');
        // 1.recuperee les techniciens d'apres base de donnees
        $techniciens = Technicien::all();
        // 2.appeler la view
        // 3.passer les techniciens dans la view.
        return view('techniciens.index', compact('techniciens'));
    }

    // // creation
    // view
    public function create()
    {
        return view('techniciens.create');
    }

    // logic
    public function store(Request $request)
    {
        // 
        $r = $request->all();
        // dd($r);
        // $t = new Technicien();
        // $t->nom = $r['nom'];
        // ...
        // $t->save();
        // cree line dans base donnees
        Technicien::create([
            // champs => form name
            'nom' => $r['nom'],
            'telephone' => $r['tel'],
            'email' => $r['email'],
            'specialite' => $r['spect'],
        ]);
        // return back(); // derniere route
        // return redirect('/techniciens/'); // envoyer vers le route '/techniciens'
        // return redirect()->route('index'); // envoyer vers route avec nom 'index'
    }

    // supression (par id)
    public function delete(Request $request, $id)
    {
        // dd('Hello', $id);
        // Technicien::delete($id);

        // where id = 1 (1 tech)
        Technicien::where('id', $id)->delete();
        return redirect()->route('index');
    }

    // // modification
    // view
    public function update(Request $request, $id)
    {
        $t = Technicien::where('id', $id)->get()->first();
        return view('techniciens.update', [
            't' => $t,
        ]);
    }

    // logic
    public function modify(Request $request, $id)
    {
        // $request => nouveau donnees
        // $id

        Technicien::where('id', $id)->update([
            'nom' => $request['nom'],
            'email' => $request['email'],
            'telephone' => $request['tel'],
            'specialite' => $request['spect'],
        ]);

        return redirect()->route('index');
    }

}
