<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // ...


        $nom = "mahmoud";
        $prenom = "elhihi";

        return view('dossier1.test1', compact('nom', 'prenom'));
    }

    public function home()
    {
        return view('test');
    }
}
