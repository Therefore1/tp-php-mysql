# TP 02 · Formulaire de contact avec CAPTCHA

Avant de valider un message pour le club informatique, il faut résoudre une addition. PHP tire les deux nombres au hasard et garde le défi en session. Le bouton « Changer le calcul » conserve le texte déjà saisi.

## Lancement

Depuis la branche `tp02-captcha`, avec PHP 8 et l’extension `mbstring` activée, exécuter `php -S localhost:8000` puis ouvrir [le formulaire](http://localhost:8000). Avec XAMPP, on peut aussi copier les fichiers dans `htdocs/contact`, démarrer Apache et ouvrir [la page XAMPP](http://localhost/contact/).

## Essai

1. Saisir un nom et un message, puis donner une réponse incorrecte. Un nouveau calcul apparaît avec le message d’erreur.
2. Cliquer sur « Changer le calcul ». Le nom et le message restent dans le formulaire.
3. Répondre au nouveau calcul et envoyer. La page affiche le message validé et propose d’en écrire un autre.

Le récapitulatif utilise la session PHP. Cet exercice fonctionne sans service de messagerie ni base de données.
