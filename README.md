# Site UNC Lyon

Site vitrine réalisé pour l'association UNC Lyon (UNC Ecully et ses environs) : présentation de l'association, organigramme et pages d'information.

## Stack technique

- **PHP 8+** — architecture MVC légère (contrôleur, vue, PDO)
- **MySQL** — base de données (requêtes préparées)
- **HTML/CSS** — templates PHP simples, FontAwesome

## Structure du projet

```
public/          Point d'entrée (index.php), assets CSS/JS/img
src/controller/  Contrôleurs frontend
src/model/       Accès base de données (PDO)
src/view/        Rendu des templates
templates/       Vues PHP (layout, header, footer)
```

## Installation locale

Prérequis : PHP 8+, Composer, MySQL.

```bash
# 1. Dépendances (autoload PSR-4)
composer install

# 2. Base de données
#    Créer une base "unc" puis importer votre jeu de données
#    (aucun dump fourni : le site lit le contenu directement en base).

# 3. Lancer le serveur
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000/

### Configuration

Les identifiants de base de données sont lus depuis les variables d'environnement
`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`. Par défaut : `localhost`, `unc`, `root`, sans mot de passe.

## Lancement avec Docker

```bash
docker compose up -d --build
```

Un service MySQL vide est démarré (base `unc` à remplir), puis le site est disponible sur http://localhost:8080/
