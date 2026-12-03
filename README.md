# Gestion des tickets

Application Symfony 7.4 de suivi de tickets pour une agence : les clients déclarent un ticket depuis la page d'accueil, le staff les consulte et change leur état, l'administrateur gère toutes les données.

## Fonctionnalités

- **Page d'accueil publique** : formulaire de déclaration d'un ticket (e-mail, catégorie, description de 20 à 250 caractères) et bouton de connexion.
- **Staff** : liste des tickets, consultation, changement d'état (la date de clôture se remplit à la fermeture).
- **Administrateur** : création, modification et suppression des tickets, catégories, états et responsables.
- Validation des données côté serveur, messages de confirmation, menu adapté au rôle.

## Installation

1. Installer les dépendances :

```
composer install
```

2. Créer un fichier `.env.local` à la racine avec l'accès à la base de données :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/tickets?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
```

3. Créer la base de données et les tables :

```
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
```

4. Charger les données de test (catégories, états, responsables, tickets, utilisateurs) :

```
symfony console doctrine:fixtures:load
```

5. Lancer le serveur :

```
symfony serve
```

L'application est disponible sur http://127.0.0.1:8000

## Comptes de test

| Rôle           | E-mail           | Mot de passe |
| -------------- | ---------------- | ------------ |
| Administrateur | admin@tickets.fr | Admin123!    |
| Staff          | staff@tickets.fr | Staff123!    |

## Technologies

Symfony 7.4, Doctrine ORM, Twig, Bootstrap 5, MySQL.
