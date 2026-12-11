<?php
session_start();

function nouveauCalcul(): void {
    $ancien = $_SESSION['calcul'] ?? [0, 0];
    do {
        $a = random_int(1, 20);
        $b = random_int(1, 9);
    } while ($a + $b === array_sum($ancien));
    $_SESSION['calcul'] = [$a, $b];
}

function h(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function champ(string $nom): string {
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

$nom = champ('nom');
$message = champ('message');
$erreur = '';
$recu = $_SESSION['recu'] ?? null;
unset($_SESSION['recu']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (champ('action') !== 'renouveler') {
        if (!isset($_SESSION['calcul']) || champ('reponse') !== (string) array_sum($_SESSION['calcul'])) {
            $erreur = 'Réponse incorrecte ou défi expiré. Essayez le nouveau calcul.';
        } elseif ($nom === '' || mb_strlen($nom) > 80 || $message === '' || mb_strlen($message) > 1000) {
            $erreur = 'Indiquez votre nom (80 caractères maximum) et un message de 1 à 1 000 caractères.';
        } else {
            $_SESSION['recu'] = ['nom' => $nom, 'message' => $message];
            nouveauCalcul();
            header('Location: index.php', true, 303);
            exit;
        }
    }
    nouveauCalcul();
} elseif (!isset($_SESSION['calcul'])) {
    nouveauCalcul();
}
[$a, $b] = $_SESSION['calcul'];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacter le club informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Contacter le club informatique</h1>
    <?php if ($recu): ?>
    <section>
        <h2>Message reçu</h2>
        <p class="succes" role="status">Merci <?= h($recu['nom']) ?>, votre message a été validé.</p>
        <p class="message"><?= h($recu['message']) ?></p>
        <a href="index.php">Écrire un autre message</a>
    </section>
    <?php else: ?>
    <section>
        <form method="post">
            <label for="nom">Votre nom</label>
            <input id="nom" name="nom" value="<?= h($nom) ?>" maxlength="80" required>
            <label for="message">Message</label>
            <textarea id="message" name="message" maxlength="1000" required><?= h($message) ?></textarea>
            <div class="defi">
                <label for="reponse">Combien font <?= $a ?> + <?= $b ?> ?</label>
                <input id="reponse" name="reponse" inputmode="numeric" autocomplete="off" required>
            </div>
            <?php if ($erreur !== ''): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
            <button name="action" value="envoyer">Envoyer</button>
            <button class="secondaire" name="action" value="renouveler" formnovalidate>Changer le calcul</button>
        </form>
    </section>
    <?php endif; ?>
</main>
</body>
</html>
