# TP 04 · Inscription à l’atelier PHP

Le formulaire vérifie côté serveur le nom complet, l’adresse e-mail, le mot de passe et sa confirmation. Chaque erreur apparaît sous le champ concerné. Après correction, le récapitulatif affiche uniquement le nom et l’adresse e-mail.

## Lancement

Avec PHP 8 et l’extension `mbstring` activée, exécuter `php -S localhost:8000` depuis la branche `tp04-formulaire` puis ouvrir [le formulaire](http://localhost:8000). Avec XAMPP, on peut aussi copier les fichiers dans `htdocs/inscription`, démarrer Apache et ouvrir [la page XAMPP](http://localhost/inscription/).

## Essai

1. Envoyer le formulaire vide pour voir les erreurs de chaque champ.
2. Saisir un nom et une adresse e-mail valide, puis deux mots de passe différents. Le nom et l’adresse restent saisis après l’envoi.
3. Saisir deux fois le même mot de passe d’au moins 8 caractères avec une majuscule, une minuscule et un chiffre. Vérifier le récapitulatif.

Cet exercice porte sur la validation. Les données sont traitées pendant la requête, sans création de compte en base.
