# Musicode

Application web de gestion de bibliothèque musicale, développée en PHP avec une architecture MVC.
Projet réalisé en équipe de 4 dans le cadre du BUT Informatique (IUT de Laval).

## Fonctionnalités

- **Comptes utilisateurs** : inscription, connexion, déconnexion, modification du nom, de l'email et du mot de passe (mots de passe hachés avec `password_hash`)
- **Catalogue** : liste des musiques, fiche détaillée de chaque morceau, ajout de nouvelles musiques
- **Bibliothèque personnelle** : chaque utilisateur ajoute les morceaux du catalogue à sa bibliothèque et peut les noter de 0 à 5
- **Messages flash** pour les retours à l'utilisateur (succès, erreurs)

## Stack technique

| Côté | Technologies |
|---|---|
| Back-end | PHP 8, PDO, routeur maison, Composer (`vlucas/phpdotenv`) |
| Base de données | MySQL (script de création : `script.sql`) |
| Front-end | HTML, Tailwind CSS |
| Déploiement | GitHub Actions : vérification de la syntaxe PHP puis envoi FTPS à chaque push sur `main` |

## Architecture

```
index.php            → point d'entrée unique et routeur
app/
├── controllers/     → logique de chaque page (login, register, account, library, musiques)
├── models/          → accès à la base de données via PDO (requêtes préparées)
├── views/           → templates PHP (layout commun : header, footer, messages flash)
└── helpers.php
public/              → CSS et images
.github/workflows/   → pipeline de déploiement continu
```

Le fichier `.htaccess` redirige toutes les requêtes vers `index.php` et bloque l'accès direct aux dossiers `app/` et `vendor/` ainsi qu'aux fichiers sensibles (`.env`, `script.sql`…).

## Lancer le projet en local

```bash
git clone https://github.com/enzocqr/td22_4_musicode.git
cd td22_4_musicode
composer install
cp .env.example .env        # puis renseigner les accès à la base de données
mysql -u <utilisateur> -p <base> < script.sql
php -S localhost:8000 index.php
```

Le site est alors accessible sur http://localhost:8000.

## Ma contribution

- Mise en place du **layout commun** (header, footer, page principale) et de la page d'accueil
- **Contrôleur de la bibliothèque** personnelle
- **Pipeline de déploiement continu** avec GitHub Actions (vérification PHP + déploiement FTPS)

## Équipe

Projet réalisé avec Axel Hamard, Mustafa et Hirow.
