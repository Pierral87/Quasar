<?php 

/* 

--- TP Jour 1 Entreprise - Route / Controllers / View - Ajout Module Services ---
Entreprise
Objectif
Mettre en pratique :
Artisan
Routes
Contrôleurs
Vues
Passage de données
Paramètres
Routes nommées

--- 1 - Créer un contrôleur
Créer un contrôleur nommé : ServiceController
php artisan make:controller ServiceController
Toutes les pages concernant les services devront être regroupées dans ce contrôleur.

--- 2 - Créer les vues
Créer les vues suivantes dans un dossier resources/views/services/
services/index.blade.php
services/show.blade.php

--- 3 - Définir les routes
Créer les routes suivantes.
URL	Nom	Méthode
/services	services.index	index()
/services/{id}	services.show	show()
Toutes les routes devront être nommées.

--- 4 - Créer les méthodes
Dans ServiceController, créer les méthodes :
index()
show($id)
Respecter exactement ces noms.

--- 5 - Créer les données
Dans la méthode index(), créer un tableau contenant plusieurs services.
Ex : 
$services = [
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

--- 6 - Afficher la liste
Transmettre le tableau à la vue.
La page devra afficher tous les services.
Le format est libre.
L'objectif est simplement de vérifier que les données arrivent correctement dans la vue.

--- 7 - La fiche d'un service
Créer la route :
/services/{id}
La méthode show($id) devra récupérer le paramètre.
Dans un premier temps, il est suffisant d'afficher :
Vous consultez le service n°3.
Les plus avancés pourront afficher le nom du service correspondant.

--- 8 - Navigation
Depuis la liste des services, chaque service devra posséder un lien vers sa fiche.
Les liens devront utiliser :
route(...)
Aucune URL ne devra être écrite directement.

*/