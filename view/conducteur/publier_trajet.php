<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier un trajet</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <a href="index.php?route=trajet.mesTrajets">Mes trajets</a>
        <a href="index.php?route=trajet.publier">Publier trajet</a>
        <a href="index.php?route=trajet.suivi">Suivi des trajets</a>
        <a href="index.php?route=auth.deconnexion">Deconnexion</a>
    </nav>

    <h1>Publier un trajet</h1>

    <form action="index.php?route=trajet.publier" method="post">
        <label>Voiture</label><br>
        <select name="voiture_id">
            <?php foreach ($voitures as $v): ?>
                <option value="<?= (int) $v['id'] ?>">
                    <?= htmlspecialchars($v['modele'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($v['immatriculation'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <label>Ville de depart</label><br>
        <input type="text" name="depart" placeholder="ex: Dakar"><br>

        <label>Ville d'arrivee</label><br>
        <input type="text" name="destination" placeholder="ex: Thies"><br>

        <label>Date et heure de depart</label><br>
        <input type="datetime-local" name="date"><br>

        <label>Places disponibles</label><br>
        <input type="number" name="places" min="1" value="4"><br>

        <label>Prix par place</label><br>
        <input type="number" name="prix" min="0" step="0.01"><br>

        <button type="submit">Publier le trajet</button>
    </form>
</body>
</html>
