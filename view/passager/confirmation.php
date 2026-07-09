<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reservation confirmee</title>
</head>
<body>
    <h1>Reservation confirmee</h1>
    <p>Reservation n° <?= (int) $reservationId ?> - reference paiement : <?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php?route=trajet.rechercher">Rechercher un autre trajet</a>
</body>
</html>
