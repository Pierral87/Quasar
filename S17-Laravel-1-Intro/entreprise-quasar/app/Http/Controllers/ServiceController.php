<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
//     private $services = [
//     [
//         "id" => 1,
//         "nom" => "direction",
//         "responsable" => "Jean-Pierre Laborde",
//         "telephone" => "01 40 12 34 56"
//     ],
//     [
//         "id" => 2,
//         "nom" => "Comptabilité",
//         "responsable" => "Claire Durand",
//         "telephone" => "01 40 12 34 57"
//     ],
//     [
//         "id" => 3,
//         "nom" => "Informatique",
//         "responsable" => "Thomas Chevel",
//         "telephone" => "01 40 12 34 58"
//     ],
//     [
//         "id" => 4,
//         "nom" => "Assistance",
//         "responsable" => "Stephanie Lafaille",
//         "telephone" => "01 40 12 34 59"
//     ]
// ];

    public function index()
    {
       

        $services = Service::all();

         return view("services.index", [
            "services" => $services
        ]);
        
    }

    public function show(int $id)
    {

        // Recherche du service par son ID 
        // $serviceTrouve = null;
        // foreach($this->services as $service) {
        //     if ($service["id"] == $id) {
        //         $serviceTrouve = $service; 
        //         break;
        //     }
        // }

        $service = Service::find($id);

        // // return "Vous consultez le service numéro : $id";
        return view("services.show", [    
            "service" => $service
            ]);
    }

    public function direction()
    {
        $service = Service::where('nom', 'Direction')->first();
        // dd($service);
         return view("services.show", [    
            "service" => $service
            ]);
    }

    public function responsables()
    {
        $services = Service::select('nom', 'responsable')->get();
        return view('services.responsables', [
            "services" => $services
        ]);
    }

    public function servicesCount()
    {
        $nombre = Service::count(); 
        return view('services.count', [
            "nombre" => $nombre
        ]);
    }

}
