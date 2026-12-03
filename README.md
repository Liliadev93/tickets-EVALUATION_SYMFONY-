# Gestion des tickets

Application Symfony 7.4 pour suivre les tickets d'une agence. Les clients déclarent un ticket sur la page d'accueil, le staff les regarde et change leur état, et l'admin gère tout le reste.

## Ce que fait l'application

- **Page d'accueil** : un formulaire pour déclarer un ticket (email, catégorie, description de 20 à 250 caractères) et un bouton pour se connecter.
- **Staff** : voir la liste des tickets, ouvrir un ticket et changer son état. La date de clôture se met toute seule quand le ticket est fermé.
- **Admin** : créer, modifier et supprimer les tickets, les catégories, les états et les responsables.
- Les données sont vérifiées côté serveur, des messages confirment chaque action et le menu change selon le rôle.

## Installation

1. Installer les dépendances :

```
composer install
```

2. Créer un fichier `.env.local` à la racine du projet avec l'accès à la base de données :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/tickets?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
```

3. Créer la base de données et les tables :

```
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
```

4. Charger les données de test (catégories, états, responsables, tickets et utilisateurs) :

```
symfony console doctrine:fixtures:load
```

5. Lancer le serveur :

```
symfony serve
```

Le site est ensuite sur http://127.0.0.1:8000

## Comptes de test

| Rôle           | Email            | Mot de passe |
| -------------- | ---------------- | ------------ |
| Administrateur | admin@tickets.fr | Admin123!    |
| Staff          | staff@tickets.fr | Staff123!    |

## Outils utilisés

Symfony 7.4, Doctrine, Twig, Bootstrap 5 et MySQL.
