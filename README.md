
# FloraDesk V2 🌱

FloraDesk est une application web de gestion de pépinière permettant de gérer les plantes, les stocks, les catégories et de consulter les commandes des clients.

Cette deuxième version remplace la gestion des données en JavaScript par un backend PHP connecté à une base de données MySQL.

## Fonctionnalités

### Inventaire

- Affichage des plantes par ordre alphabétique.
- Recherche par nom.
- Filtrage par catégorie.
- Pagination des résultats.
- Identification des stocks critiques.

### Gestion des plantes

- Ajout d'une plante.
- Modification d'une plante.
- Suppression avec confirmation.
- Protection contre la suppression des plantes déjà commandées.
- Validation des données côté serveur.
- Messages de succès et d'erreur.

### Commandes

- Consultation des commandes.
- Affichage des informations des clients.
- Consultation des détails de chaque commande.
- Calcul des sous-totaux et des montants totaux.

### Tableau de bord

- Nombre total de références.
- Quantité totale en stock.
- Valeur totale du stock.
- Chiffre d'affaires des commandes livrées.
- Liste des plantes en stock critique.

## Technologies utilisées

- HTML5
- Tailwind CSS v4
- PHP 8
- PDO
- MySQL 8.4
- Docker Compose
- phpMyAdmin
- Lucide Icons
- Git et GitHub

## Prérequis

- PHP 8 ou supérieur
- Extensions PHP : PDO, pdo_mysql et mbstring
- Docker
- Docker Compose
- Node.js et npm
- Git

## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/MohaAarab/floradesk-v2.git
cd floradesk-v2
```

### 2. Démarrer la base de données

```bash
docker compose up -d
```

Les fichiers `database/schema.sql` et `database/data.sql` permettent d'initialiser automatiquement la base de données lors du premier démarrage avec un volume vide.

### 3. Installer les dépendances

```bash
npm install
```

### 4. Compiler Tailwind CSS

```bash
npm run build
```

Pour travailler en mode développement :

```bash
npm run dev
```

### 5. Démarrer le serveur PHP

```bash
php -S localhost:8000
```

### 6. Accéder à l'application

- Application : http://localhost:8000
- phpMyAdmin : http://localhost:8080

## Configuration de la base de données

| Paramètre | Valeur |
|-----------|--------|
| Host | 127.0.0.1 |
| Port | 3307 |
| Database | floradesk |
| Utilisateur | root |
| Mot de passe | root |

Ces identifiants sont réservés à un environnement de développement local.

## Structure du projet

```text
floradesk-v2/
├── database/
│   ├── schema.sql
│   └── data.sql
├── dist/
│   └── output.css
├── includes/
│   ├── header.php
│   └── footer.php
├── src/
│   ├── css/
│   │   └── input.css
│   ├── categories.php
│   ├── commandes.php
│   ├── dashboard.php
│   └── plantes.php
├── ajouter.php
├── commande-details.php
├── commandes.php
├── config.php
├── dashboard.php
├── functions.php
├── index.php
├── modifier.php
├── supprimer.php
├── docker-compose.yml
├── package.json
└── README.md
```

## Base de données

La base de données est composée de sept tables :

- categories
- plants
- suppliers
- clients
- orders
- plant_suppliers
- order_items

Les relations sont assurées par des clés étrangères.

Les contraintes SQL permettent de garantir la cohérence des données.

## Sécurité

- Requêtes préparées avec PDO.
- Validation des formulaires côté serveur.
- Échappement des données avec htmlspecialchars().
- Modification et suppression via la méthode POST.
- Protection CSRF pour la suppression.
- Transaction SQL lors de la suppression.
- Protection de l'intégrité référentielle.


## Auteur

Mohamed Aarab

Projet individuel — FloraDesk V2
