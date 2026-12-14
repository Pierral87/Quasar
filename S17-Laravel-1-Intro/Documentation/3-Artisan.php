<?php 
/* 
----------------------------------------------------------------------------
----------------------------------------------------------------------------
----------------------------------------------------------------------------
Chapitre 3 — Artisan
----------------------------------------------------------------------------

--- Qu'est-ce qu'Artisan ?
Artisan est l'interface en ligne de commande officielle de Laravel.

Il permet d'exécuter de nombreuses tâches directement depuis le terminal, sans avoir à créer ou modifier manuellement certains fichiers.

Grâce à Artisan, il est notamment possible de :
créer des contrôleurs 
créer des modèles 
créer des migrations 
lancer le serveur de développement 
vider le cache 
exécuter les migrations 
lancer les tests 
afficher des informations sur l'application.

Artisan permet donc d'automatiser une grande partie du travail du développeur.

--- Comment fonctionne Artisan ?

Toutes les commandes Artisan commencent par :
php artisan
php exécute l'interpréteur PHP.
artisan est le programme fourni par Laravel.
On ajoute ensuite une commande spécifique.

Exemple :
php artisan migrate

Chaque commande possède son propre rôle.

--- Afficher la version de Laravel
Pour connaître la version de Laravel utilisée dans le projet :
php artisan --version
Cette commande permet également de vérifier qu'Artisan fonctionne correctement.

--- Afficher toutes les commandes disponibles
Pour afficher la liste complète des commandes :
php artisan list
ou simplement :
php artisan
Laravel affiche alors toutes les commandes disponibles classées par catégories.
Au fil de la formation, nous découvrirons progressivement les commandes les plus utiles.

--- La commande about
Laravel propose une commande permettant d'obtenir rapidement des informations sur le projet :
php artisan about
Cette commande affiche notamment :
la version de Laravel 
la version de PHP 
l'environnement utilisé 
les informations sur la base de données 
les systèmes de cache 
les principaux services configurés.

Elle est très utile pour vérifier rapidement la configuration d'un projet.

--- Les commandes make
Les commandes make: permettent de générer automatiquement différents fichiers.

Au lieu de créer manuellement un fichier et de respecter l'arborescence du framework, Laravel s'occupe de tout.

Exemples :
Commande	
php artisan make:controller HomeController	        Crée un contrôleur
php artisan make:model Employe	                    Crée un modèle
php artisan make:migration create_employes_table	Crée une migration
php artisan make:factory EmployeFactory	            Crée une factory
php artisan make:seeder EmployeSeeder	            Crée un seeder

Durant cette formation, nous utiliserons régulièrement les commandes make: afin de générer automatiquement les différents éléments de notre application.

--- Lancer le serveur de développement
Laravel intègre un serveur web destiné au développement.
Il peut être lancé grâce à la commande :
php artisan serve
Par défaut, le site est accessible à l'adresse :
http://127.0.0.1:8000
Cette commande est utilisée uniquement pendant le développement.
En production, l'application sera exécutée par un serveur web tel qu'Apache ou Nginx.

--- Pourquoi utiliser Artisan ?
Artisan présente plusieurs avantages :
il automatise la création de nombreux fichiers 
il réduit les erreurs de manipulation 
il respecte automatiquement l'architecture de Laravel 
il accélère considérablement le développement.
Il fait partie des outils essentiels du framework Laravel.

--- Les principales commandes utilisées
Cette liste sera complétée au fur et à mesure de la formation.

Commande	
php artisan --version	                Affiche la version de Laravel
php artisan list	                    Affiche toutes les commandes disponibles
php artisan about	                    Affiche les informations du projet
php artisan serve	                    Lance le serveur de développement
php artisan make:controller NomController	Crée un contrôleur
php artisan make:model NomModele	    Crée un modèle
php artisan make:migration NomMigration	Crée une migration
php artisan make:factory NomFactory	    Crée une factory
php artisan make:seeder NomSeeder	    Crée un seeder

*/