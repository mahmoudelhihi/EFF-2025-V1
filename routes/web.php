<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TechnicienController;

Route::get('/', function () {
    return view('welcome');
});

// view 
Route::get('/test', function () {
    $nom = "ilyas";
    $imane = "imane";
    $doha = "doha";

    // return view('test', [
    //     'nom' => $nom,
    //     // 'nom2' => $imane,
    // ]);

    return view('test', compact('nom', 'imane', 'doha'));
});

// view dans dossier
// Route::get('/home', function () {
//     return view('dossier1.test1');
// });

// view utilisant controller
// Route::get('/home2', [HomeController::class, 'index']);

// group les routes dans meme controller
Route::controller(HomeController::class)->group(function () {
    Route::get('/route1', 'index');
    Route::get('/route2', 'home');
});

Route::controller(TechnicienController::class)->group(function () {
    Route::get('/techniciens', 'index')->name('index');
    Route::get('/techniciens/create', 'create')->name('create');
    Route::post('/techniciens/store', 'store')->name('store');
    Route::delete('/technicien/delete/{id}', 'delete')->name('delete');
    Route::get('/technicien/update/{id}', 'update')->name('update');
    Route::post('/technicien/update/{id}', 'modify')->name('modify');

    // get : affichage
    // post : envoi donnees
    // patch: modification
    // put: creation | modification
    // delete: suprimer
});