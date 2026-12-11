<?php
function h(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function champ(string $nom): string {
    return is_string($_POST[$nom] ?? null) ? $_POST[$nom] : '';
}

$nom = trim(champ('nom'));
$email = trim(champ('email'));
$motDePasse = champ('mot_de_passe');
$confirmation = champ('confirmation');
$erreurs = [];
$envoye = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($envoye) {
    if ($nom === '' || mb_strlen($nom) > 100 || !preg_match("~^\\p{L}[\\p{L}\\p{M}]*(?:[ '’-][\\p{L}\\p{M}]+)*$~uD", $nom)) {
        $erreurs['nom'] = 'Indiquez un nom valide (lettres, espaces, apostrophes ou traits d’union).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $erreurs['email'] = 'Indiquez une adresse e-mail valide.';
    }
    if (mb_strlen($motDePasse) < 8 || !preg_match('/[a-z]/', $motDePasse)
        || !preg_match('/[A-Z]/', $motDePasse) || !preg_match('/[0-9]/', $motDePasse)) {
        $erreurs['mot_de_passe'] = 'Le mot de passe doit respecter les quatre critères ci-dessous.';
    }
    if ($confirmation === '' || $confirmation !== $motDePasse) {
        $erreurs['confirmation'] = 'Saisissez à nouveau le même mot de passe.';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription à l’atelier PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Inscription à l’atelier PHP</h1>
    <section>
    <?php if ($envoye && !$erreurs): ?>
        <h2>Récapitulatif</h2>
        <p class="succes" role="status">Votre formulaire est validé.</p>
        <dl>
            <dt>Nom complet</dt><dd><?= h($nom) ?></dd>
            <dt>Adresse e-mail</dt><dd><?= h($email) ?></dd>
        </dl>
        <a href="index.php">Nouvelle inscription</a>
    <?php else: ?>
        <form method="post" novalidate>
            <label for="nom">Nom complet</label>
            <input id="nom" name="nom" autocomplete="name" maxlength="100" value="<?= h($nom) ?>" required>
            <?php if (isset($erreurs['nom'])): ?><p class="erreur"><?= h($erreurs['nom']) ?></p><?php endif; ?>

            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required>
            <?php if (isset($erreurs['email'])): ?><p class="erreur"><?= h($erreurs['email']) ?></p><?php endif; ?>

            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="new-password" required>
            <?php if (isset($erreurs['mot_de_passe'])): ?><p class="erreur"><?= h($erreurs['mot_de_passe']) ?></p><?php endif; ?>
            <p class="aide">Au moins 8 caractères, dont une majuscule (A–Z), une minuscule (a–z) et un chiffre.</p>

            <label for="confirmation">Confirmer le mot de passe</label>
            <input id="confirmation" name="confirmation" type="password" autocomplete="new-password" required>
            <?php if (isset($erreurs['confirmation'])): ?><p class="erreur"><?= h($erreurs['confirmation']) ?></p><?php endif; ?>
            <button>Valider l’inscription</button>
        </form>
    <?php endif; ?>
    </section>
</main>
</body>
</html>
