<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reserver un trajet</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <span>Rechercher trajet</span>
        <span>Resultat de recherche</span>
    </nav>

    <h1>Reserver un trajet</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><?= htmlspecialchars($trajet['depart'], ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($trajet['destination'], ENT_QUOTES, 'UTF-8') ?></p>

    <form action="index.php?route=reservation.reserver" method="post">
        <input type="hidden" name="trajet_id" value="<?= (int) $trajet['id'] ?>">

        <label>Nom</label><br>
        <input type="text" name="nom"><br>
        <label>Prenom</label><br>
        <input type="text" name="prenom"><br>
        <label>Telephone</label><br>
        <input type="text" name="telephone"><br>

        <label>Nombre de places</label><br>
        <input type="number" name="nb_places" min="1" value="1" max="<?= (int) $trajet['places_disponibles'] ?>"><br>

        <p>Prix par place : <?= number_format($trajet['prix_place'], 0, ',', ' ') ?> FCFA</p>

        <button type="submit">Continuer le paiement</button>
    </form>
</body>
</html>
