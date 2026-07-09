<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Information paiement</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <span>Reserver un trajet</span>
        <span>Paiement</span>
    </nav>

    <h1>Information paiement</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p>Montant total : <strong><?= number_format($reservation['montant'], 0, ',', ' ') ?> FCFA</strong></p>

    <form action="index.php?route=reservation.payer" method="post">
        <label>Numero de carte</label><br>
        <input type="text" name="numero_carte" placeholder="1234 5678 0000 0000"><br>

        <label>Date d'expiration</label><br>
        <input type="text" name="date_expiration" placeholder="MM/AAAA"><br>

        <label>CVV</label><br>
        <input type="text" name="cvv" placeholder="123"><br>

        <label>Nom sur la carte</label><br>
        <input type="text" name="nom_carte" placeholder="FATOU NDIAYE"><br>

        <button type="submit">Payer <?= number_format($reservation['montant'], 0, ',', ' ') ?> FCFA</button>
    </form>
</body>
</html>
