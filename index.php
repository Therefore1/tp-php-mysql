<?php
session_start();
require __DIR__ . '/connexion.php';

function h(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function champ(array $source, string $cle): string {
    return is_string($source[$cle] ?? null) ? trim($source[$cle]) : '';
}

$_SESSION['jeton'] ??= bin2hex(random_bytes(32));
$info = $_SESSION['info'] ?? '';
unset($_SESSION['info']);
$erreur = '';
$nom = '';
$email = '';
$vue = champ($_GET, 'vue');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$recherche = champ($_GET, 'q');

if ($vue === 'modifier' || $vue === 'supprimer') {
    $requete = $pdo->prepare('SELECT nom, email FROM etudiants WHERE id = ?');
    $requete->execute([$id ?: 0]);
    $fiche = $requete->fetch();
    if (!$fiche) {
        http_response_code(404);
        exit('Fiche introuvable. <a href="index.php">Retour à l’annuaire</a>');
    }
    $nom = $fiche['nom'];
    $email = $fiche['email'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['jeton'], champ($_POST, 'jeton'))) {
        http_response_code(403);
        exit('Formulaire expiré. <a href="index.php">Retour à l’annuaire</a>');
    }
    if ($vue === 'supprimer') {
        $requete = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
        $requete->execute([$id]);
        $_SESSION['info'] = 'Fiche supprimée.';
    } else {
        $nom = champ($_POST, 'nom');
        $email = champ($_POST, 'email');
        if ($nom === '' || mb_strlen($nom) > 100) {
            $erreur = 'Saisissez un nom de 1 à 100 caractères.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $erreur = 'Saisissez une adresse e-mail valide.';
        } else {
            try {
                if ($vue === 'modifier') {
                    $requete = $pdo->prepare('UPDATE etudiants SET nom = ?, email = ? WHERE id = ?');
                    $requete->execute([$nom, $email, $id]);
                    $_SESSION['info'] = 'Fiche modifiée.';
                } else {
                    $requete = $pdo->prepare('INSERT INTO etudiants (nom, email) VALUES (?, ?)');
                    $requete->execute([$nom, $email]);
                    $_SESSION['info'] = 'Étudiant ajouté.';
                }
            } catch (PDOException $e) {
                if (($e->errorInfo[1] ?? 0) != 1062) {
                    throw $e;
                }
                $erreur = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
    }
    if ($erreur === '') {
        header('Location: index.php', true, 303);
        exit;
    }
}

if ($vue !== 'supprimer' && $vue !== 'modifier') {
    $requete = $pdo->prepare('SELECT id, nom, email FROM etudiants WHERE LOCATE(?, nom) > 0 OR LOCATE(?, email) > 0 ORDER BY nom, id');
    $requete->execute([$recherche, $recherche]);
    $etudiants = $requete->fetchAll();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annuaire des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Annuaire des étudiants</h1>
    <?php if ($info !== ''): ?><p class="succes" role="status"><?= h($info) ?></p><?php endif; ?>
    <section>
    <?php if ($vue === 'supprimer'): ?>
        <h2>Supprimer la fiche</h2>
        <p>Confirmer la suppression de <strong><?= h($nom) ?></strong> (<?= h($email) ?>) ?</p>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= h($_SESSION['jeton']) ?>">
            <button class="danger">Confirmer la suppression</button>
            <a href="index.php">Annuler</a>
        </form>
    <?php else: ?>
        <h2><?= $vue === 'modifier' ? 'Modifier la fiche' : 'Ajouter un étudiant' ?></h2>
        <?php if ($erreur !== ''): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= h($_SESSION['jeton']) ?>">
            <label for="nom">Nom complet</label>
            <input id="nom" name="nom" value="<?= h($nom) ?>" maxlength="100" required>
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="<?= h($email) ?>" maxlength="254" required>
            <button><?= $vue === 'modifier' ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($vue === 'modifier'): ?><a href="index.php">Annuler</a><?php endif; ?>
        </form>
    <?php endif; ?>
    </section>
    <?php if (isset($etudiants)): ?>
    <section>
        <h2>Liste des étudiants</h2>
        <form method="get">
            <label for="q">Rechercher par nom ou e-mail</label>
            <input id="q" type="search" name="q" value="<?= h($recherche) ?>">
            <button>Rechercher</button>
            <?php if ($recherche !== ''): ?><a href="index.php">Tout afficher</a><?php endif; ?>
        </form>
        <?php if (!$etudiants): ?>
            <p>Aucun étudiant trouvé.</p>
        <?php else: ?>
        <div class="tableau">
            <table>
                <thead><tr><th>Nom</th><th>E-mail</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($etudiants as $etudiant): ?>
                    <tr>
                        <td><?= h($etudiant['nom']) ?></td>
                        <td><?= h($etudiant['email']) ?></td>
                        <td>
                            <a href="?vue=modifier&amp;id=<?= (int) $etudiant['id'] ?>">Modifier</a>
                            <a href="?vue=supprimer&amp;id=<?= (int) $etudiant['id'] ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</main>
</body>
</html>
