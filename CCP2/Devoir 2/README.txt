README – Application de Notation de Films

SOMMAIRE :

1. Structure du projet
2. Structure de la base de données
3. Rôles et permissions des utilisateurs
4. Fonctionnement des fonctionnalités CRUD
5. Sécurité et bonnes pratiques
6. Utilisation




===================================================
1. Structure du projet
===================================================

Le dossier contient les fichiers suivants :

/projet_films/
│
├── DB_init.sql      # Création et structure de la base de données
├── DB_insert.sql    # Insertion des données initiales (films, internautes)
├── DB_users.sql     # Création des comptes utilisateurs MySQL et attribution des permissions
│
├── index.php        # Page de connexion (authentification des utilisateurs)
└── notations.php    # Interface principale (CRUD sur les notations)

===================================================
2. Structure de la base de données
===================================================

La base de données s’appelle films_ratings.
Elle est composée de trois tables reliées entre elles par des clés étrangères :

Tables :

Internautes
-id_user (PK) : identifiant unique.
-email
-nom
-prenom


Film
-id_film (PK) : identifiant unique.
-titre : nom du film.

Notation
-id_notation (PK) : identifiant unique.
-id_user (FK) : référence à Internautes(id_user).
-id_film (FK) : référence à Film(id_film).
-note : valeur numérique comprise entre 0 et 10.


Logique des relations :
- Un utilisateur peut attribuer plusieurs notes → relation 1-N entre Internautes et Notation.
- Un film peut recevoir plusieurs notes → relation 1-N entre Film et Notation.
- Chaque enregistrement dans Notation lie un utilisateur à un film.

===================================================
3. Rôles et permissions des utilisateurs
===================================================

Les utilisateurs sont définis dans DB_users.sql.
Chaque utilisateur MySQL correspond à un internaute réel de la table Internautes.

Types de rôles :

Admin
Compte : admin
Password : admin_password123
Droits : ALL PRIVILEGES sur la base films_ratings

Accès complet à toutes les fonctionnalités (création, modification, suppression de toute notation).

Users
Comptes : créés à partir des adresses présentes dans Internautes    (ex : alice, bob, etc.)
Droits : SELECT, INSERT, UPDATE sur leurs propres notations uniquement.

Ne peuvent ni modifier ni supprimer les notations d’autres utilisateurs.



===================================================
4. Fonctionnement des fonctionnalités CRUD
===================================================

Le fichier notations.php gère les quatre opérations principales :

│Action	│Description	                                                                                        │Accès
├────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────
│Create	│Ajout d’une nouvelle notation (film + note). L’utilisateur simple ne peut créer qu’en son nom propre.	│Admin et Users
│Read	│Affichage de la liste des notations, avec filtres par film et par internaute.	                        │Tous
│Update	│Modification d’une note existante. Un user ne peut modifier que ses propres notes.	                    │Admin et Users
│Delete	│Suppression d’une notation. Réservée à l’administrateur.	                                            │Admin uniquement
└────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────

La page affiche également :

-un message de confirmation après chaque action,
-une zone de filtrage dynamique,
-le nombre total de notations affichées.



===================================================
5. Sécurité et bonnes pratiques
===================================================

L’application applique plusieurs mesures de sécurité :

1. Requêtes préparées (PDO)
        Toutes les interactions avec la base utilisent des requêtes préparées ($pdo->prepare()).

        Empêche les injections SQL.

2. Contrôle de session
        Vérification stricte via $_SESSION['user'] et $_SESSION['role'].

        Redirection vers index.php si l’utilisateur n’est pas connecté.

3. Gestion des rôles côté serveur

        Chaque action (création, modification, suppression) est conditionnée par le rôle stocké en session.

        Un utilisateur simple ne peut jamais agir sur des données ne lui appartenant pas.

4. Validation des entrées

        Vérification de la plage de notes (0 <= note <= 10).

        Utilisation de htmlspecialchars() pour éviter les failles XSS à l’affichage.

5. Séparation logique

        Les scripts SQL (création, insertion, permissions) sont séparés du code PHP, limitant les erreurs et simplifiant le déploiement.





===================================================
6. Utilisation
===================================================

1.      Démarrer les services Apache et MySQL depuis le panneau de contrôle XAMPP. 
                MySQL = port 3306

2.      Ouvrir phpMyAdmin : http://localhost/phpmyadmin

3.      Importer les fichiers SQL dans cet ordre :

                DB_init.sql
                DB_insert.sql
                DB_users.sql

4.      Placer le dossier du projet (par exemple /SQL/) dans le répertoire : C:\xampp\htdocs\

5.      Ouvrir le navigateur et accéder à :     http://localhost/SQL/index.php

6.      Connexion :

                Compte administrateur : admin

                Utilisateurs : les emails enregistrés dans la table Internautes.
