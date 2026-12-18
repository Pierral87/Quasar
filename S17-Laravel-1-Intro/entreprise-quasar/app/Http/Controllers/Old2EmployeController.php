<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeController extends Controller
{

    public $employes = array(
        array('id_employes' => '350', 'prenom' => 'Jean-pierre', 'nom' => 'Laborde', 'sexe' => 'm', 'service' => 'direction', 'date_embauche' => '2010-12-09', 'salaire' => '5000'),
        array('id_employes' => '388', 'prenom' => 'Clement', 'nom' => 'Gallet', 'sexe' => 'm', 'service' => 'commercial', 'date_embauche' => '2010-12-15', 'salaire' => '2300'),
        array('id_employes' => '415', 'prenom' => 'Thomas', 'nom' => 'Winter', 'sexe' => 'm', 'service' => 'commercial', 'date_embauche' => '2011-05-03', 'salaire' => '3550'),
        array('id_employes' => '417', 'prenom' => 'Chloe', 'nom' => 'Dubar', 'sexe' => 'f', 'service' => 'production', 'date_embauche' => '2011-09-05', 'salaire' => '1900'),
        array('id_employes' => '491', 'prenom' => 'Elodie', 'nom' => 'Fellier', 'sexe' => 'f', 'service' => 'secretariat', 'date_embauche' => '2011-11-22', 'salaire' => '1600'),
        array('id_employes' => '509', 'prenom' => 'Fabrice', 'nom' => 'Grand', 'sexe' => 'm', 'service' => 'comptabilite', 'date_embauche' => '2011-12-30', 'salaire' => '2900'),
        array('id_employes' => '547', 'prenom' => 'Melanie', 'nom' => 'Collier', 'sexe' => 'f', 'service' => 'commercial', 'date_embauche' => '2012-01-08', 'salaire' => '3100'),
        array('id_employes' => '592', 'prenom' => 'Laura', 'nom' => 'Blanchet', 'sexe' => 'f', 'service' => 'direction', 'date_embauche' => '2012-05-09', 'salaire' => '4500'),
        array('id_employes' => '627', 'prenom' => 'Guillaume', 'nom' => 'Miller', 'sexe' => 'm', 'service' => 'commercial', 'date_embauche' => '2012-07-02', 'salaire' => '1900'),
        array('id_employes' => '655', 'prenom' => 'Celine', 'nom' => 'Perrin', 'sexe' => 'f', 'service' => 'commercial', 'date_embauche' => '2012-09-10', 'salaire' => '2700'),
        array('id_employes' => '699', 'prenom' => 'Julien', 'nom' => 'Cottet', 'sexe' => 'm', 'service' => 'secretariat', 'date_embauche' => '2013-01-05', 'salaire' => '1390'),
        array('id_employes' => '701', 'prenom' => 'Mathieu', 'nom' => 'Vignal', 'sexe' => 'm', 'service' => 'informatique', 'date_embauche' => '2013-04-03', 'salaire' => '2500'),
        array('id_employes' => '739', 'prenom' => 'Thierry', 'nom' => 'Desprez', 'sexe' => 'm', 'service' => 'secretariat', 'date_embauche' => '2013-07-17', 'salaire' => '1500'),
        array('id_employes' => '780', 'prenom' => 'Amandine', 'nom' => 'Thoyer', 'sexe' => 'f', 'service' => 'communication', 'date_embauche' => '2014-01-23', 'salaire' => '2100'),
        array('id_employes' => '802', 'prenom' => 'Damien', 'nom' => 'Durand', 'sexe' => 'm', 'service' => 'informatique', 'date_embauche' => '2014-07-05', 'salaire' => '2250'),
        array('id_employes' => '854', 'prenom' => 'Daniel', 'nom' => 'Chevel', 'sexe' => 'm', 'service' => 'informatique', 'date_embauche' => '2015-09-28', 'salaire' => '3100'),
        array('id_employes' => '876', 'prenom' => 'Nathalie', 'nom' => 'Martin', 'sexe' => 'f', 'service' => 'juridique', 'date_embauche' => '2016-01-12', 'salaire' => '3550'),
        array('id_employes' => '900', 'prenom' => 'Benoit', 'nom' => 'Lagarde', 'sexe' => 'm', 'service' => 'production', 'date_embauche' => '2016-06-03', 'salaire' => '2550'),
        array('id_employes' => '933', 'prenom' => 'Emilie', 'nom' => 'Sennard', 'sexe' => 'f', 'service' => 'commercial', 'date_embauche' => '2017-01-11', 'salaire' => '1800'),
        array('id_employes' => '990', 'prenom' => 'Stephanie', 'nom' => 'Lafaye', 'sexe' => 'f', 'service' => 'assistant', 'date_embauche' => '2017-03-01', 'salaire' => '1775')
    );

    public function accueil()
    {
        // return "Bienvenue dans le contrôleur Employe ! ";
        return view("accueil");
    }

    public function liste()
    {
        return view('employes', [
            "employes" => $this->employes
        ]);
    }

    public function fiche(int $id)
    {
        return "Employé $id";
    }

    public function index()
    {
        $title = "Liste des employés";
        $entreprise = "Pierrantreprise";
        $employes = $this->employes;
        $admin = true;
        $age = 16;
        $tentative = 5;
        return view("employes.index", compact('title', 'employes', "entreprise", "admin", "age", "tentative"));
    }

    public function exoblade()
    {
        $entreprise = "MyEntreprise";
        $employes = $this->employes;

        return view("employes.exoblade", compact("entreprise", "employes"));
    }

    public function indexDB()
    {

        // RAW SQL
        // $employes = DB::select("SELECT * FROM employes");
        // $employes = DB::select("SELECT * FROM employes WHERE service = 'informatique'");

        // Requête prepare 
        // $service = "informatique";
        // $employes = DB::select("SELECT * FROM employes WHERE service=?", [$service]);

        // DB::insert("INSERT INTO employes (prenom, nom, sexe, service, date_embauche, salaire) VALUES (?, ?, ?, ?, ?, ?)", ["Frodon", "Sacquet", "m", "exploration", "2026-01-01", 2500]);

        // DB::update .......
        // DB::delete .................

        // Query Builder 
        // $employes = DB::table('employes')->get();
        // $employes = DB::table('employes')
        //             ->where('service', 'informatique')
        //             ->get();
        // $employes = DB::table('employes')
        //             ->select('nom', 'prenom', 'service', 'salaire')
        //             ->orderBy('salaire', 'desc')
        //             ->get();

        // $employes = DB::table('employes')
        //     ->orderBy('salaire', 'desc')
        //     ->limit(5)
        //     ->get();

        // $employes = DB::table('employes')
        //     ->where("salaire", ">", 2000)
        //     ->orderBy('salaire', 'desc')
        //     ->get();

        // les get() récupère des collections
        // le first() récupère un objet
        // $employe = DB::table('employes')
        //     ->where('id', 350)
        //     ->first();

        //    $employe = DB::table('employes')
        //             ->find(350);

        //     $count = DB::table('employes')->count();

        // dd($count);

        // DB::table('employes')
        //     ->insert([
        //         "prenom" => "Gandalf",
        //         "nom" => "Le Gris",
        //         "service" => "magique",
        //         "salaire" => 12000,

        //     ]);

        // DB::table('employes')
        // ->where('id', 350)
        // ->update(([
        //     "salaire" => 6000
        // ]));

        // pour delete on where et puis on ->delete()

        // where....  orWhere..... whereBetween.... whereNull.....  

        // dd($employes);

        // dd($employe);



        // Eloquent 
        $employes = Employe::all();
        // $employe = Employe::find(350);

        // On a quelques instructions rapide sur Employe comme all(), find()
        // Après pour les requêtes plus complexe, on utilise exactement la meme syntaxe que le Query Builder 
        // $employes = Employe::where('service', 'informatique')->get();

        // Creation d'un Employe par Eloquent
        // Methode 1 
        // $employe = new Employe();
        // $employe->prenom = "Sam";
        // $employe->nom = "Gamegie";
        // $employe->service = "jardinage";
        // $employe->salaire = 1000;
        // $employe->save();

        // Methode 2 
        // Employe::create([
        //     "prenom" => "Saroumane",
        //     "nom" => "Le Blanc",
        //     "service" => "magique",
        //     "sexe" => "m"
        // ]);

        $employe = Employe::find(350);
        $employe->salaire = 7000;
        $employe->save();

        // Pour supprimer, destroy 

        // $employe->destroy();
        // ou 
        // Employe::destroy(999);

        //    dd( Employe::count());


        // dd(Employe::latest()->get());

        // dd(Employe::factory()->make());

        // Employe::factory()->create();

        Employe::factory()->count(10)->create();



        // dd($employe);
        // dd($employes);

        return view("employes.indexDB", compact("employes"));
    }

    public function requete()
    {
        // 1 Afficher tous les employés.
        // $req = Employe::all();
        // 2 Afficher uniquement les prénoms.
        // $req = Employe::pluck('prenom');
        // 3 Afficher uniquement les employés du service comptabilite.
        // $req = Employe::where('service', 'comptabilite')->get();
        // 4 Afficher les employés dont le salaire dépasse 2500 €.
        // 5 Afficher les employés recrutés après le 1er janvier 2020.
        // 6 Afficher les employés classés par nom.
        // 7 Afficher les employés classés du salaire le plus élevé au plus faible.
        // 8 Afficher les 5 premiers employés.
        // 9 Afficher les employés dont le prénom commence par A.
        // 10 Afficher le nombre total d'employés.
        // 11 Afficher le salaire moyen.
        // 12 Afficher le salaire moyen par service.
        // 13 Afficher le nombre d'employés par service.
        // 14 Afficher le nombre d'hommes et de femmes.
        // 15 Afficher les services différents.
        // 16 Afficher le dernier employé embauché.
        // 17 Afficher l'employé gagnant le plus gros salaire.
        // 18 Afficher le salarié le moins payé.
        // 19 Afficher les employés du service commercial gagnant plus de 2200 €.
        // 20 Afficher les employés recrutés entre 2020 et 2024.
        // 21 Augmenter tous les salaires de 100 €.
        // 22 Supprimer tous les employés du service Marketing.

        // dd($req);
    }
}
