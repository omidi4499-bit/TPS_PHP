# TP 05 - Formulaire de connexion PHP

Ce projet présente une authentification simple avec PHP et les sessions.

## Prérequis

- PHP 7.4 ou une version plus récente
- Un navigateur web

## Démarrage

Depuis le dossier du projet, lancez le serveur PHP intégré :

```powershell
php -S localhost:8000
```

Ouvrez ensuite :

[http://localhost:8000/login.php](http://localhost:8000/login.php)

## Informations de connexion

| Profil | Identifiant | Mot de passe |
| --- | --- | --- |
| Administrateur | `admin` | `Ensa@2026` |
| Membre | `member` | `Ensas@2026` |

## Fonctionnement

1. L'utilisateur saisit son identifiant et son mot de passe.
2. PHP vérifie l'identifiant et le mot de passe haché sur la page `login.php`.
3. Si les informations sont correctes, l'identifiant, le nom et le rôle sont enregistrés dans `$_SESSION`.
4. L'utilisateur est redirigé vers `profil.php`.
5. Depuis cette page, il peut consulter ses informations et se déconnecter.
6. La déconnexion détruit les données de session.

## Pages du projet

- `login.php` : formulaire de connexion et vérification des informations.
- `profil.php` : espace membre accessible uniquement après connexion.
- `logout.php` : traitement sécurisé de la déconnexion.

## Sécurité intégrée

- Protection contre la fixation d'identifiant de session.
- Jeton CSRF pour le formulaire de connexion et la déconnexion.
- Vérification des mots de passe avec `password_verify()`.
- Échappement des données affichées avec `htmlspecialchars()`.
- Déconnexion effectuée en méthode POST.

## Sessions PHP utilisées

- `session_start()` démarre ou reprend la session.
- `$_SESSION` contient les informations de l'utilisateur connecté.
- `session_unset()` retire les variables de session à la déconnexion.
- `session_destroy()` détruit complètement la session.
- Les visiteurs non connectés sont automatiquement redirigés vers `login.php`.

> Cette version utilise un utilisateur simulé dans le code PHP. Dans une application réelle, les identifiants doivent être stockés dans une base de données et les mots de passe hachés avec `password_hash()`.
