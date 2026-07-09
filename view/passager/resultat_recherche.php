<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Resultat de recherche</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <span>Rechercher trajet</span>
        <span>Resultat de recherche</span>
        <span>Reserver un trajet</span>
        <span>Paiement</span>
    </nav>

    <h1>Resultat</h1>

    <?php if (empty($trajets)): ?>
        <p>Aucun trajet ne correspond a votre recherche.</p>
    <?php endif; ?>

    <?php foreach ($trajets as $t): ?>
        <div>
            <p>
                <?= date('H:i', strtotime($t['date'])) ?> -
                <strong><?= htmlspecialchars($t['depart'], ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($t['destination'], ENT_QUOTES, 'UTF-8') ?></strong>
                - <?= number_format($t['prix_place'], 0, ',', ' ') ?> FCFA
                - <?= (int) $t['places_disponibles'] ?> places restantes
            </p>
            <a href="index.php?route=reservation.reserver&trajet_id=<?= (int) $t['id'] ?>">
                <button type="button">Reserver</button>
            </a>
        </div>
    <?php endforeach; ?>
</body>
</html>
