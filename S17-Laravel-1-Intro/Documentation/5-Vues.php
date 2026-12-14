<?php 
/* 
----------------------------------------------------------------------------
----------------------------------------------------------------------------
----------------------------------------------------------------------------
Chapitre 5 — Les Vues
----------------------------------------------------------------------------

--- Pourquoi les vues existent-elles ?
Lorsque nous développons un site web, nous devons produire des pages HTML qui seront affichées dans le navigateur de l'utilisateur.

En PHP natif, il est fréquent d'écrire directement du HTML dans les fichiers PHP.
Exemple :
<?php
echo "<h1>Bonjour</h1>";
?>

Cette méthode fonctionne, mais elle mélange rapidement le code PHP et le code HTML.
Lorsque l'application devient plus importante, il devient difficile de s'y retrouver.

Laravel adopte une autre approche.
Il sépare la logique de l'application de son affichage.
La logique est placée dans les routes ou les contrôleurs, tandis que l'affichage est confié à des vues.
Une vue est donc un fichier dont le rôle est de construire la page HTML envoyée au navigateur.

--- Où sont stockées les vues ?
Toutes les vues d'une application Laravel sont placées dans le dossier :
resources/
└── views/
C'est dans ce dossier que nous créerons toutes les pages de notre site.

Par exemple :
resources/
└── views/
    ├── accueil.blade.php
    ├── presentation.blade.php
    ├── employes.blade.php
    └── contact.blade.php

Chaque fichier représente généralement une page de l'application.

--- L'extension .blade.php
Les vues Laravel possèdent généralement l'extension :
.blade.php
Cette extension indique que le fichier pourra utiliser le moteur de template Blade.

Pour le moment, nous n'utiliserons pas encore les fonctionnalités de Blade.
Nos fichiers contiendront simplement du HTML classique.
Dans le chapitre suivant, nous découvrirons pourquoi cette extension est si importante.

--- Afficher une vue
Pour afficher une vue, Laravel fournit le helper view().

Exemple :
Route::get('/', function () {
    return view('accueil');
});

Laravel recherche automatiquement le fichier :
resources/views/accueil.blade.php
Il n'est pas nécessaire de préciser le chemin complet ni l'extension.
Laravel les ajoute automatiquement.

--- Comment Laravel retrouve une vue ?
Prenons l'exemple suivant :
return view('contact');
Laravel effectue automatiquement la correspondance suivante :
contact
        ↓
resources/views/contact.blade.php

De la même manière :
return view('employes');
correspond à :
resources/views/employes.blade.php

Ce mécanisme simplifie considérablement l'appel des vues.

--- Retourner une vue depuis une route
Une route peut directement retourner une vue.

Exemple :
Route::get('/presentation', function () {
    return view('presentation');
});

Lorsque l'utilisateur visite :
/presentation
Laravel exécute la route puis affiche la vue correspondante.
Cette approche est parfaitement adaptée aux pages simples.

--- Retourner une vue depuis un contrôleur
Le plus souvent, une vue est renvoyée par un contrôleur.

Exemple :
public function accueil()
{
    return view('accueil');
}

La route appelle alors simplement la méthode du contrôleur :
Route::get('/', [EmployeController::class, 'accueil']);

Cette organisation permet de conserver des routes courtes et des contrôleurs responsables de la logique de l'application.

--- Transmettre des données à une vue
Une vue peut recevoir des informations provenant de la route ou d'un contrôleur.

Exemple :
$entreprise = [
    "nom" => "Pierrantreprise",
    "ville" => "Tokyo"
];

return view('entreprise', [
    'entreprise' => $entreprise
]);

La vue reçoit alors automatiquement une variable nommée :
$entreprise
Ces données pourront ensuite être affichées dans la page.
Nous verrons précisément comment les afficher grâce à Blade dans le chapitre suivant.

--- Transmettre un tableau
Il est également possible de transmettre un tableau contenant plusieurs éléments.

Exemple :
$employes = [
    [
        "id_employes" => 1,
        "prenom" => "Jean",
        "nom" => "Martin"
    ],
    [
        "id_employes" => 2,
        "prenom" => "Claire",
        "nom" => "Durand"
    ]
];

return view('employes', [
    'employes' => $employes
]);

Pour le moment, nous utiliserons principalement cette technique afin de simuler des données avant de connecter notre application à une base de données.

Plus tard, ces tableaux seront remplacés par des données provenant d'Eloquent et de notre base MySQL.

--- Le rôle des vues dans l'architecture MVC
Dans le modèle MVC :
Model : gère les données.
View : affiche les données.
Controller : prépare les données et choisit la vue à afficher.

La vue ne doit pas contenir la logique métier de l'application.
Son rôle est uniquement de présenter les informations à l'utilisateur.
Cette séparation rend le code plus lisible, plus réutilisable et plus facile à maintenir.

--- Ce qu'il faut retenir

À l'issue de ce chapitre, nous savons :

où sont stockées les vues 
créer une nouvelle vue 
afficher une vue grâce au helper view() 
comprendre le lien entre view('nom') et le fichier correspondant 
transmettre des données à une vue 
transmettre un tableau de données.

Pour l'instant, nos vues sont de simples fichiers HTML.

Plus tard, nous découvrirons Blade, le moteur de template de Laravel, qui permettra de rendre ces vues dynamiques grâce aux variables, aux boucles, aux conditions, aux layouts et aux composants.

--- Les erreurs fréquentes
Oublier de créer le fichier correspondant au nom passé à view().
Se tromper dans le nom de la vue (view('Accueil') au lieu de view('accueil')).
Écrire du code métier directement dans une vue.
Penser qu'une vue est un simple fichier PHP : dans Laravel, elle fait partie de la couche View du modèle MVC.
Confondre une vue et Blade. Une vue est une page de l'application ; Blade est le moteur de template qui permet d'y ajouter des fonctionnalités dynamiques.

*/