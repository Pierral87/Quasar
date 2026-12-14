<?php 
/* 
----------------------------------------------------------------------------
----------------------------------------------------------------------------
----------------------------------------------------------------------------
Chapitre 4 — Les Routes 
----------------------------------------------------------------------------

--- Pourquoi les routes existent-elles ?

Avant de découvrir Laravel, il est important de comprendre le problème que les routes viennent résoudre.
En PHP natif, chaque page du site correspond généralement à un fichier.

Par exemple :
index.php
contact.php
services.php
login.php

Lorsqu'un utilisateur saisit une URL dans son navigateur, il demande directement un fichier au serveur.

http://monsite.fr/contact.php

Le serveur exécute alors ce fichier et renvoie le résultat au navigateur.
Laravel fonctionne différemment.
Toutes les requêtes arrivent d'abord dans un unique fichier situé dans le dossier public/ :
public/index.php

Ce fichier constitue le point d'entrée de l'application.
Laravel analyse ensuite l'URL demandée afin de déterminer quel code doit être exécuté.
Cette étape est réalisée par le système de routing.
Une route est donc une règle qui associe une URL à une action.

Cette action pourra être :
une fonction (closure)
un contrôleur
plus tard une ressource ou une API.

Pendant cette première partie du cours, nous utiliserons uniquement des fonctions anonymes (closures).

Les contrôleurs seront introduits après. 

--- Où sont définies les routes ?
Toutes les routes destinées au site web sont définies dans le fichier :
routes/web.php
C'est dans ce fichier que nous écrirons nos premières routes.

Exemple fourni par Laravel :
Route::get('/', function () {
    return view('welcome');
});

Cette route signifie :
lorsqu'un utilisateur demande l'URL /,
Laravel exécute la fonction associée,
puis retourne la vue welcome.

--- Les méthodes HTTP
Une route répond toujours à une méthode HTTP.
Les deux méthodes les plus courantes sont :

Méthode	Utilisation
GET	    Afficher une ressource ou une page
POST	Envoyer des données au serveur

Au cours de cette première semaine, nous utiliserons principalement ces deux méthodes mais on verra qu'il sera bon par la suite d'utiliser aussi les méthodes delete, put, patch

--- Les routes GET
La méthode Route::get() permet de répondre à une requête HTTP de type GET.

Syntaxe :
Route::get('/url', function () {
    // Code exécuté
});

Premier exemple :
Route::get('/bonjour', function () {
    return "Bonjour tout le monde";
});

Lorsque l'utilisateur visite :
http://localhost:8000/bonjour
Laravel exécute cette fonction puis affiche :
Bonjour tout le monde

--- Retourner du HTML
Une route peut également retourner directement du HTML.
Route::get('/presentation', function () {

    return "
        <h1>Entreprise</h1>
        <p>Bienvenue sur notre site.</p>
    ";

});

Même si cela fonctionne parfaitement, cette solution devient rapidement difficile à maintenir.
C'est pourquoi Laravel propose un système de vues que nous utiliserons ensuite.

--- Retourner une vue
Pour afficher une véritable page HTML, on utilise le helper view().

Exemple :
Route::get('/bonjour', function () {

    return view('bonjour');

});

Laravel recherchera automatiquement le fichier :
resources/views/bonjour.blade.php
Le développeur sépare ainsi la logique PHP de l'affichage HTML.

--- Passer des données à une vue
Une vue n'est pas limitée à du HTML statique.
Il est possible de lui transmettre des données.

Exemple :
Route::get('/entreprise', function () {
    $entreprise = [
        "nom" => "Pierrantreprise",
        "ville" => "Tokyo"
    ];

    return view("entreprise", [
        "entreprise" => $entreprise
    ]);

});

Dans la vue :
{{ $entreprise["nom"] }}
{{ $entreprise["ville"] }}

Laravel rend automatiquement ces variables disponibles dans la vue.

--- Exemple avec notre projet Entreprise
Pendant cette première semaine, nous ne possédons pas encore de base de données.
Nous utiliserons donc un tableau PHP simulant les employés de notre entreprise.

$employes = [
    [
        "id_employes" => 1,
        "prenom" => "Jean",
        "nom" => "Martin",
        "service" => "Informatique"
    ],
    [
        "id_employes" => 2,
        "prenom" => "Claire",
        "nom" => "Durand",
        "service" => "Comptabilité"
    ]
];

La route devient alors :
Route::get('/employes', function () use ($employes) {
    return view('employes', [
        "employes" => $employes
    ]);
});

Ici, le mot-clé use permet à la fonction anonyme d'accéder à une variable définie en dehors de celle-ci.

Remarque : l'utilisation de use est une fonctionnalité du langage PHP et non de Laravel. Nous l'utilisons ici uniquement pour simplifier notre premier exemple. Plus tard, les données proviendront d'un contrôleur puis d'une base de données.

--- Les paramètres de route
Une route peut recevoir des paramètres directement dans l'URL.

Exemple :
Route::get('/bonjour/{prenom}', function ($prenom) {
    return "Bonjour ".$prenom;
});

Si l'utilisateur visite :
/bonjour/Pierre

Laravel transmet automatiquement :
$prenom = "Pierre";

Les paramètres permettent de rendre une route dynamique.

Autre exemple :
Route::get('/employe/{id}', function ($id) {
    return "Employé n°".$id;
});

Plus tard, ce paramètre permettra de récupérer automatiquement un employé dans la base de données.

--- Les routes POST
Une route POST est utilisée lorsqu'un utilisateur envoie des données.

Exemple :
Route::post('/contact', function (Request $request) {
    dd($request->all());
});

Cette route sera appelée lorsqu'un formulaire sera soumis.

Contrairement à une route GET, elle ne sert généralement pas à afficher une page mais à traiter des données.

--- Les routes nommées
Une route peut recevoir un nom.

Exemple :
Route::get('/employes', function () {
    // ...
})->name('employes');

Le nom de la route est totalement indépendant de son URL.

Il permet de référencer une route plus facilement dans le reste de l'application.

--- Le helper route()
Laravel fournit le helper route() permettant de générer automatiquement une URL à partir du nom d'une route.

Exemple :
route('employes')

Dans une vue Blade :
<a href="{{ route('employes') }}">
    Liste des employés
</a>

Si l'URL change ultérieurement, il suffira de modifier la route dans web.php.
Tous les liens continueront de fonctionner sans modifier les vues.
C'est pourquoi il est fortement conseillé de toujours utiliser les routes nommées.

--- Ce qu'il faut retenir

À l'issue de ce chapitre, nous savons :

définir une route GET ;
définir une route POST ;
retourner une chaîne de caractères ;
retourner du HTML ;
retourner une vue ;
transmettre des données à une vue ;
utiliser des paramètres dans une URL ;
nommer une route ;
générer automatiquement une URL grâce au helper route().

Les routes constituent le point d'entrée de toute application Laravel.

Dans le chapitre suivant, nous allons constater que notre fichier web.php commence déjà à contenir beaucoup de logique. Nous découvrirons alors les contrôleurs, dont le rôle sera justement de déplacer cette logique dans des classes dédiées.

--- Les erreurs fréquentes
Oublier le / au début de l'URL.
Confondre une route GET et une route POST.
Retourner directement beaucoup de HTML dans une route au lieu d'utiliser une vue.
Oublier de transmettre une variable à la vue avec view().
Accéder à une variable qui n'a pas été envoyée à la vue.
Modifier directement les liens dans les vues au lieu d'utiliser des routes nommées et le helper route().
Penser que le mot-clé use est propre à Laravel : il s'agit d'une fonctionnalité du langage PHP permettant à une fonction anonyme d'utiliser une variable définie à l'extérieur.
*/