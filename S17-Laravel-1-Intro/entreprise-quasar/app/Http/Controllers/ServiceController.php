<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private $services = [
    [
        "id" => 1,
        "nom" => "direction",
        "responsable" => "Jean-Pierre Laborde",
        "telephone" => "01 40 12 34 56"
    ],
    [
        "id" => 2,
        "nom" => "Comptabilité",
        "responsable" => "Claire Durand",
        "telephone" => "01 40 12 34 57"
    ],
    [
        "id" => 3,
        "nom" => "Informatique",
        "responsable" => "Thomas Chevel",
        "telephone" => "01 40 12 34 58"
    ],
    [
        "id" => 4,
        "nom" => "Assistance",
        "responsable" => "Stephanie Lafaille",
        "telephone" => "01 40 12 34 59"
    ]
];

    public function index()
    {
        return view("services.index", [
            "services" => $this->services
        ]);
    }

    public function show(int $id)
    {

        // Recherche du service par son ID 
        $serviceTrouve = null;
        foreach($this->services as $service) {
            if ($service["id"] == $id) {
                $serviceTrouve = $service; 
                break;
            }
        }

        // return "Vous consultez le service numéro : $id";
        return view("services.show", [
            "id" => $id,
            "service" => $serviceTrouve
            ]);
    }

}
