# TP 01 · Annuaire des étudiants

Un étudiant possède un nom complet et une adresse e-mail unique. On peut ajouter sa fiche, la retrouver par nom ou e-mail, la modifier et la supprimer après confirmation.

## Lancement avec XAMPP

1. Démarrer MySQL et Apache dans XAMPP.
2. Ouvrir phpMyAdmin et importer `base.sql`. Le script crée la base `tp_annuaire` et la table `etudiants`.
3. Copier les fichiers de cette branche dans `C:\xampp\htdocs\annuaire`.
4. Ouvrir [l’annuaire](http://localhost/annuaire/).

La connexion utilise les paramètres locaux habituels de XAMPP (port 3306, utilisateur `root`, mot de passe vide). Pour une autre configuration, définir `DB_HOST`, `DB_PORT`, `DB_USER` et `DB_PASSWORD` dans l’environnement de PHP.

Avec PHP 8, les extensions `pdo_mysql` et `mbstring`, on peut aussi importer le SQL puis lancer `php -S localhost:8000` depuis la branche et ouvrir [la page locale](http://localhost:8000).

## Essai

Ajouter « Lina Amrani » avec `lina@example.org`, chercher « Amrani », puis modifier l’adresse. Cliquer sur « Supprimer » et confirmer sur la page suivante. Le tableau revient à son état initial.
