# TP 04 — Formulaire d'inscription

Formulaire d'inscription en PHP avec validation côté serveur, messages d'erreur accessibles et récapitulatif des données valides.

## Fonctionnalités

- Validation du nom (2 à 40 caractères, lettres, espaces, apostrophes et traits d'union).
- Validation de l'adresse e-mail.
- Validation d'un numéro de téléphone à 10 chiffres commençant par 0.
- Vérification de la robustesse du mot de passe : au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.
- Conservation des champs non sensibles après une soumission invalide.
- Échappement des valeurs affichées afin de prévenir l'injection HTML.
- Interface responsive avec retours d'erreur associés aux champs.

Le mot de passe sert uniquement à la validation : il n'est ni affiché ni enregistré.

## Prérequis

- PHP 7.4 ou plus récent.
- Un navigateur récent.

Aucune base de données ni dépendance supplémentaire n'est nécessaire.

## Lancer le formulaire

Depuis la racine du dépôt, démarrez le serveur PHP intégré :

```bash
php -S localhost:8000
```

Ouvrez ensuite [http://localhost:8000/tp4_formulaire.php](http://localhost:8000/tp4_formulaire.php).

## Limites

Ce formulaire est un exercice pédagogique : il valide les champs et affiche un récapitulatif, mais ne crée pas de compte et ne stocke aucune donnée.
