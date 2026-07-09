<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi des trajets</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <a href="index.php?route=trajet.mesTrajets">Mes trajets</a>
        <a href="index.php?route=trajet.publier">Publier trajet</a>
        <a href="index.php?route=trajet.suivi">Suivi des trajets</a>
        <a href="index.php?route=auth.deconnexion">Deconnexion</a>
    </nav>

    <h1>Mes trajets</h1>

    <?php foreach ($trajets as $t): ?>
        <div>
            <p>
                <?= date('H:i', strtotime($t['date'])) ?> -
                <strong><?= htmlspecialchars($t['depart'], ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($t['destination'], ENT_QUOTES, 'UTF-8') ?></strong>
                - <?= (int) $t['places_reservees'] ?> / <?= (int) $t['places_disponibles'] + (int) $t['places_reservees'] ?> places reservees
                - <?= number_format($t['prix_place'], 0, ',', ' ') ?> FCFA
            </p>

            <?php if ($t['status'] === 'en_attente'): ?>
                <span>En attente</span>
                <form action="index.php?route=trajet.demarrer" method="post" style="display:inline;">
                    <input type="hidden" name="trajet_id" value="<?= (int) $t['id'] ?>">
                    <button type="submit">Demarrer</button>
                </form>
            <?php elseif ($t['status'] === 'en_cours'): ?>
                <span>En cours</span>
                <form action="index.php?route=trajet.terminer" method="post" style="display:inline;">
                    <input type="hidden" name="trajet_id" value="<?= (int) $t['id'] ?>">
                    <button type="submit">Terminer</button>
                </form>
            <?php else: ?>
                <span>Termine</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>
