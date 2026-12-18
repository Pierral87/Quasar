<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index',
        compact('employes')
        );
    }

    public function create() 
    {
        return view('employes.create');
    }

    public function store() 
    {
        // dd("store");
        Employe::create([
            'prenom' => request("prenom"),
            "nom" => request("nom"),
            "service" => request("service"),
            "sexe" => request("sexe"),
            "date_embauche" => request("date_embache"),
            "salaire" => request("salaire")
        ]);

        return redirect()->route('employes.index');
    }

    public function show(Employe $employe)
    {
        // $employe = Employe::find($id);
        // dd($employe);
        return view('employes.show',
        compact('employe')
        );
    }

    public function edit(Employe $employe)
    {
        return view('employes.edit',
        compact('employe')
        );
    }

    public function update(Request $request, Employe $employe)
    {
        // dd($request);
        $employe->update([
            "prenom" => $request->prenom,
            "nom" => $request->nom, 
            "service" => $request->service, 
            "sexe" => $request->sexe,
            "date_embauche" => $request->date_embauche,
            "salaire" => $request->salaire,
        ]);

        return redirect()->route('employes.index');
    }

    public function destroy(Employe $employe)
    {
        $employe->delete();
        return redirect()->route('employes.index');
    }
}
