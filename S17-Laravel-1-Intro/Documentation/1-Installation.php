<?php 
/* 

----------------------------------------------------------------------------
----------------------------------------------------------------------------
----------------------------------------------------------------------------
Chapitre 1 — Installation de Laravel
----------------------------------------------------------------------------


--- Installation de Laravel
Qu'est-ce que Composer ?
Composer est le gestionnaire de dépendances officiel de PHP.
Son rôle est de télécharger automatiquement les bibliothèques dont un projet a besoin.
Laravel étant lui-même une bibliothèque PHP très complète, son installation se fait grâce à Composer.
Contrairement à une installation manuelle, Composer permet également de mettre à jour facilement le framework ainsi que toutes ses dépendances.

--- Vérifier les prérequis :
Dans le terminal :
php -v  Permet de vérifier que PHP est bien installé et d'afficher sa version.
composer -v  Permet de vérifier que Composer est installé.
node -v  Vérifie l'installation de Node.js.
npm -v  Vérifie l'installation de npm.

--- Le Laravel Installer
Laravel fournit un petit programme appelé Laravel Installer.
Une fois installé, celui-ci ajoute une nouvelle commande disponible dans le terminal :
laravel

Cette commande permet de créer rapidement un nouveau projet Laravel sans avoir à saisir une longue commande Composer.

Installation :
composer global require laravel/installer

Vérification :
laravel --version

--- Création d'un projet
Pour créer un nouveau projet Laravel :
laravel new entreprise

Laravel télécharge alors automatiquement :
le framework ;
toutes les bibliothèques PHP nécessaires ;
la structure complète du projet ;
les fichiers de configuration.
Le projet est immédiatement prêt à être utilisé.

Méthode 2 pour installer un projet laravel sans laravel installer 
composer create-project laravel/laravel entreprise

--- Le rôle de Node.js
Laravel ne repose pas uniquement sur PHP.
Les ressources Front-End (CSS et JavaScript) sont gérées par Node.js.
Les dépendances JavaScript sont définies dans le fichier :
package.json

Elles sont installées grâce à la commande :
npm install


--- Le serveur de développement
Pendant le développement, Laravel embarque un petit serveur web.

Celui-ci est lancé grâce à Artisan :
php artisan serve

Par défaut, l'application est accessible à l'adresse :
http://127.0.0.1:8000

Ce serveur est uniquement destiné au développement.
En production, Laravel sera exécuté par un véritable serveur web (Apache ou Nginx).

--- Vite
Laravel utilise Vite pour compiler automatiquement les ressources Front-End.

Le serveur Vite est lancé avec :
npm run dev

Pendant le développement, cette commande reste généralement ouverte dans un second terminal.
À chaque modification des fichiers CSS ou JavaScript, les ressources sont automatiquement recompilées.

Les principales commandes utilisées : 

composer global require laravel/installer	    Installe le Laravel Installer
laravel --version	                            Affiche la version du Laravel Installer
laravel new entreprise	                        Crée un nouveau projet Laravel
cd entreprise	                                Se déplacer dans le dossier du projet
code .	                                        Ouvrir le projet dans Visual Studio Code
npm install	                                    Installer les dépendances Front-End
php artisan serve	                            Lancer le serveur de développement
npm run dev	                                    Lancer le serveur Vite

On vient de créer un projet qui contient beaucoup de dossiers. C'est normal si tout vous paraît obscur pour l'instant. Notre prochain chapitre sera justement une visite guidée de cette architecture

*/