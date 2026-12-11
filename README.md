# TP 06 — Téléversement de fichiers

Petite interface PHP pour téléverser, consulter et supprimer des images et des documents.

## Prérequis

- PHP 7 ou plus récent.
- Le serveur PHP doit pouvoir créer et écrire dans le dossier `uploads/`.
- Pour une détection MIME complète, activez l’extension PHP `fileinfo`. Sans elle, les images sont vérifiées avec leurs métadonnées et les PDF avec leur signature.

## Lancer le projet

Depuis le dossier du projet, démarrez le serveur PHP intégré :

```powershell
php -S localhost:8000
```

Ouvrez ensuite [http://localhost:8000/tp6_upload.php](http://localhost:8000/tp6_upload.php).

Le dossier `uploads/` est créé automatiquement au premier chargement. En hébergement, configurez `upload_max_filesize` à au moins `2M` et `post_max_size` à une valeur supérieure, par exemple `3M`.

## Fonctionnalités

- Accepte les fichiers JPG, JPEG, PNG et PDF, jusqu’à 2 Mo.
- Contrôle l’extension et le type réel du fichier côté serveur.
- Génère un nom aléatoire unique et enregistre le fichier avec `move_uploaded_file()`.
- Affiche les fichiers importés, avec aperçu des images et lien d’ouverture.
- Affiche les erreurs de téléversement et permet la suppression par formulaire POST protégé par jeton CSRF.

Le formulaire utilise `enctype="multipart/form-data"` et les fichiers reçus sont traités via `$_FILES`.
