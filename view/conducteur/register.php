<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Covoiturage - Inscription</title>
</head>
<body>
    <h1>Covoiturage</h1>
    <h2>Espace conducteur</h2>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="index.php?route=auth.register" method="post">
        <label>Nom</label><br>
        <input type="text" name="nom"><br>
        <label>Prenom</label><br>
        <input type="text" name="prenom"><br>
        <label>Email</label><br>
        <input type="email" name="mail" placeholder="exemple@gmail.com"><br>
        <label>Mot de passe</label><br>
        <input type="password" name="mot_de_passe"><br>
        <label>Confirmer le mot de passe</label><br>
        <input type="password" name="confirmation"><br>
        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>
