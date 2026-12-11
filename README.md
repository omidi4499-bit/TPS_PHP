# TP 03 — Salon de discussion

Mini-application de messagerie instantanée réalisée en PHP. Les participants choisissent un pseudo, publient des messages horodatés et consultent les 15 messages les plus récents. Le fil s'actualise automatiquement toutes les 5 secondes et peut aussi être rafraîchi manuellement.

## Fonctionnalités

- Choix et modification du pseudo, conservé dans la session PHP.
- Publication de messages via un formulaire HTTP `POST`.
- Horodatage automatique à l'heure du serveur.
- Historique chronologique limité aux 15 derniers messages.
- Actualisation automatique et bouton d'actualisation manuelle.
- Persistance dans un fichier texte (`messages.txt`), sans base de données.

## Prérequis

- PHP 7.4 ou plus récent.
- Un navigateur récent avec JavaScript activé.
- Aucun paquet ou service de base de données supplémentaire.

## Lancer avec le serveur PHP intégré

Depuis le dossier du projet, exécutez :

```bash
php -S localhost:8000
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000) dans votre navigateur.

## Lancer avec XAMPP

1. Copiez le dossier du projet dans le répertoire `htdocs` de XAMPP, par exemple `htdocs/tp3_chat`.
2. Démarrez Apache dans le panneau de contrôle XAMPP.
3. Ouvrez [http://localhost/tp3_chat/](http://localhost/tp3_chat/) dans votre navigateur.

## Persistance des messages

Les messages sont enregistrés dans `messages.txt`, créé automatiquement lors du premier envoi. Le processus PHP/Apache doit avoir le droit d'écrire dans le dossier du projet. Ce fichier est ignoré par Git afin de ne pas publier l'historique local des conversations.

Le pseudo est conservé dans la session du navigateur. Les dates affichées utilisent le fuseau horaire configuré sur le serveur PHP.

## Limites

Cette application est destinée à un exercice pédagogique. La persistance par fichier texte convient à une petite démonstration, mais pas à un salon public ou à un usage avec un grand nombre de participants.
