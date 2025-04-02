# Prekar_PPIL_S6

## Lien du site

https://prekar.helioho.st/


## Lien tableau d'avancement

https://docs.google.com/spreadsheets/d/1yA3M5oBLiQihs3X7C3_OtCqoIqgjB324s9etydmTNCI/edit?gid=0#gid=0


## Sites similaires
- https://fr.getaround.com/
- https://turo.com/fr/fr
- https://www.roadstr.fr/


## Guide d'installation

### Prérequis : 

- PHP 8.1 ou supérieur 
- Composer (gestionnaire de dépendances PHP) 
- MySQL 5.7 ou supérieur 
- Symfony CLI 
 

Suivez ces commandes pour installer et utiliser l’application : 

Cloner le projet : 

```console
git clone https://gitlab.univ-lorraine.fr/keita43u/prekar_ppil_s6.git 
cd prekar_ppil_s6/prekar/ 
```

Installer les dépendances : 

```console
composer install 
```

Créer la base de données et exécuter les migrations : 

```console
symfony console doctrine:database:create 
```

Supprimez le contenu du dossier migrations pour ne pas avoir de conflits avec les migrations existantes

```console
symfony console make:migration 
symfony console doctrine:migrations:migrate 
```

Lancer le serveur : 

```console
symfony server:start –d 
```

L’application devrait normalement maintenant être accessible sur votre navigateur depuis http://localhost:8000, ou avec un port différent qui sera écrit sur le terminal au lancement du serveur. 

Vous pouvez également ouvrir la page avec : 

```console
symfony open:local 
```
