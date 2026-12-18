<?php

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
})->name("home");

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

// Route::get("/employes", [EmployeController::class, "liste"]);
// Route::get("/employes", [EmployeController::class, "index"])->name("employes.index");
// Route::get("/employes/create", [EmployeController::class, "create"])->name("employes.create");
// Route::post("/employes", [EmployeController::class, "store"])->name("employes.store");
// Route::get("/employes/{employe}", [EmployeController::class, "show"])->name("employes.show");
// Route::get('/employes/{employe}/edit', [EmployeController::class, "edit"])->name("employes.edit");
// Route::put('/employes/{employe}', [EmployeController::class, "update"])->name("employes.update");
// Route::delete('/employes/{employe}', [EmployeController::class, "destroy"])->name("employes.destroy");

Route::resource('employes', EmployeController::class);






// Route::get("/exoblade", [EmployeController::class, "exoblade"])->name("employes.exoblade");
// Route::get("/indexDB", [EmployeController::class, "indexDB"])->name("employes.indexDB");
// Route::get("/requete", [EmployeController::class, "requete"])->name("employes.requete");



// ----------------------------------------
Route::get('/services', [ServiceController::class, "index"])->name("services.index");
Route::get('/services/direction', [ServiceController::class, "direction"])->name("services.direction");
Route::get('/services/responsables', [ServiceController::class, "responsables"])->name("services.responsables");
Route::get('/services/count', [ServiceController::class, "servicesCount"])->name("services.count");
Route::get('/services/{id}', [ServiceController::class, "show"])->name("services.show");
