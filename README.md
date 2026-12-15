# ligucode

> Les digicodes de la Maison des Ligues, gérés en quelques clics.

**ligucode** est une application web PHP/MySQL qui sert à gérer les digicodes d'accès aux salles de la **Maison des Ligues**. Elle se branche sur la base de réservation de salles **MRBS** (application VALRES).

## Fonctionnalités

- **Connexion** des utilisateurs à partir de la table `mrbs_users`, avec trois niveaux : visiteur, utilisateur et administrateur.
- **Mot de passe oublié** : un nouveau mot de passe aléatoire et unique est généré, puis envoyé par e-mail.
- **Modification du mot de passe** depuis l'espace connecté.
- **Agenda des salles** : consultation des créneaux occupés par date et par salle pour les comptes utilisateur et administrateur.
- **Liste des digicodes** (table `mrbs_digicode`).
- **Modification d'un digicode** : choix du digicode dans une liste, saisie du digicode actuel, puis du nouveau avec confirmation.
- **Nous contacter** : envoi d'un e-mail à un ou plusieurs utilisateurs choisis dans une liste.
- **Délai de validité** du digicode réglable autour des heures de réservation (`$DELAI_DIGICODE`, 1 h par défaut).

## Structure

```
.
├── index.php                     # Page de connexion / déconnexion
├── accueil.php                   # Accueil après connexion (nom, niveau)
├── menu.php                      # Onglets du menu de navigation
├── reservations.php              # Agenda des salles en lecture seule
├── listeDigicodes.php            # Liste des digicodes
├── modifierDigicode.php          # Modification d'un digicode
├── modifierMotDePasse.php        # Changement du mot de passe
├── motDePasseOublie.php          # Mot de passe oublié
├── verifierAdresseMail.php       # Recherche de l'utilisateur par e-mail
├── envoyerNouveauMotDePasse.php  # Réinitialisation et envoi du nouveau mot de passe
├── nousContacter.php             # Formulaire « Nous contacter »
├── envoyerMessage.php            # Envoi des e-mails
├── include/
│   ├── _inc_parametres.php       # Paramètres BDD, délai digicode, e-mail émetteur
│   ├── _inc_connexion.php        # Connexion PDO à MySQL
│   ├── codeAleatoire.php         # Génération d'un code aléatoire unique
│   ├── mise_en_page.php          # En-tête, menu, pied de page et icônes communs
│   ├── Outils.class.php          # Boîte à outils (dates, e-mails…)
│   ├── redirect.php              # Redirection
│   └── reservations.php          # Lecture des salles et des réservations MRBS
├── styles/style.css              # Feuille de style (affichage responsive)
└── images/logo.png               # Logo de la Maison des Ligues
```

## Prérequis

- PHP avec l'extension PDO MySQL
- MySQL / MariaDB avec une base MRBS qui contient les tables `mrbs_users` et `mrbs_digicode`
- Un serveur web (Apache, WAMP, XAMPP…)
- Un serveur capable d'envoyer des e-mails (fonction `mail()` de PHP)

## Installation

1. Copier le projet dans le répertoire du serveur web.
2. Importer la base MRBS (par défaut `mrbs_19`).
3. Adapter `include/_inc_parametres.php` :
   ```php
   $PARAM_HOTE = "localhost";
   $PARAM_port = '3306';
   $PARAM_USER = "root";
   $PARAM_PWD  = "...";
   $PARAM_BDD  = "mrbs_19";
   $DELAI_DIGICODE = 3600;            // en secondes
   $ADR_MAIL_EMETTEUR = "...";
   ```
4. Ouvrir `index.php` dans le navigateur.

## Agenda des salles

La base configurée doit contenir les tables `mrbs_area`, `mrbs_room` et `mrbs_entry` utilisées par MRBS. L’agenda présente les créneaux occupés sans le titre ni l’identité du réservant. L’affichage et le filtre par date utilisent le fuseau `Europe/Paris` par défaut. Si MRBS utilise un autre fuseau, renseigner `$FUSEAU_RESERVATIONS` dans `include/_inc_parametres.php`.

## Bot de migrations

Le workflow GitHub Actions **Migrations** vérifie ligucode sur MySQL et MariaDB à chaque pull request et à chaque push sur `main`. Les séries de référence de la CI sont PHP 8.6 avec Apache et PDO MySQL, MySQL 9.7 et MariaDB 12.3. Elles sont configurées dans [`.github/migrations/versions.json`](.github/migrations/versions.json).

Le lundi à 06 h 17 UTC, le bot recherche la prochaine série stable de PHP et les séries LTS de MySQL et MariaDB signalées par les images Docker officielles. Chaque série PHP candidate est testée sur les deux moteurs. Pour chaque évolution de moteur, le bot exporte un jeu de données MRBS fictif depuis la série de référence et le restaure sur la série candidate du même moteur. Les vérifications couvrent la syntaxe PHP, la connexion, la lecture de l’agenda ainsi que la lecture et la modification d’un digicode.

Si la matrice réussit, le bot ouvre une pull request par technologie pour mettre à jour les séries de référence de la CI. Le dépôt doit autoriser la création de pull requests dans **Settings → Actions → General → Workflow permissions**. La création d’une pull request par `GITHUB_TOKEN` peut nécessiter une approbation pour démarrer sa propre CI. Le workflow peut aussi être lancé depuis **Actions → Migrations → Run workflow**, avec la simulation activée par défaut. Les essais utilisent exclusivement les conteneurs et données fictives de la CI et couvrent la restauration logique de ces données.
