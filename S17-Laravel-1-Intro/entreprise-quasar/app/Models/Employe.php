<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;
    // Si jamais ma primary key ne s'appelait pas id tout court (c'est la convention Laravel qu'on devrait toujours utiliser)
    // protected $primaryKey = "id_employes";

    // public $timestamps = false;

    protected $fillable = [
        "prenom",
        "nom",
        "sexe",
        "service",
        "date_embauche",
        "salaire"
    ];

}
