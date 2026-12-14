<?php

use App\Http\Controllers\EmployeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function() {
    return "Bonjour tout le monde";
});

Route::get('/presentation', function() {
    return "
    <h1>Entreprise Quasar</h1>
    <p>Bienvenue sur notre app en Laravel ! </p>
    ";
});

Route::get('/bonjour2', function() {
    return view('bonjour');
});

Route::get('/employe', function() {
    $employe = [
        "nom" => "Laborde",
        "prenom" => "Jean-Pierre",
    ];

    return view("employe", [
        "employe" => $employe
    ]);
});

// Route::get('/employes', function() use($employes){

//     return view('employes', [
//         "employes" => $employes
//     ]);

// });

Route::get('/bonjour/{prenom}', function ($prenom) {
    return "Bonjour $prenom"; 
});

// Route::get('/employe/{id}', function ($id) {
//     return "Employé numéro $id";
// });

Route::get('/contactez-moi', function() {
    return view('contact');
})->name("contact");

Route::post('/contact', function(Request $request) {
    return "Coucou le form est traité !";
});

Route::get("/entreprise", function() {
    return "C'est l'entreprise Pierra";
})->name("entreprise");

Route::get('/accueil', [EmployeController::class, "accueil"]);
Route::get("/employes", [EmployeController::class, "liste"]);
Route::get("/employe/{id}", [EmployeController::class, "fiche"]);