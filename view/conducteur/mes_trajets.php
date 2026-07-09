<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes trajets</title>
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
    <h2>A venir</h2>

    <?php if (empty($trajets)): ?>
        <p>Aucun trajet publie pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($trajets as $t): ?>
        <div>
            <p>
                <?= date('d M', strtotime($t['date'])) ?> - <?= date('H:i', strtotime($t['date'])) ?> -
                <strong><?= htmlspecialchars($t['depart'], ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($t['destination'], ENT_QUOTES, 'UTF-8') ?></strong>
                - <?= (int) $t['places_reservees'] ?> / <?= (int) $t['places_disponibles'] + (int) $t['places_reservees'] ?> places reservees
            </p>
            <p><?= number_format($t['prix_place'], 0, ',', ' ') ?> FCFA - Confirme</p>
        </div>
    <?php endforeach; ?>
</body>
</html>
