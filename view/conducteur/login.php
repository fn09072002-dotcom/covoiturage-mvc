<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Covoiturage - Connexion</title>
</head>
<body>
    <h1>Covoiturage</h1>
    <h2>Espace conducteur</h2>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="index.php?route=auth.login" method="post">
        <label for="mail">Email</label><br>
        <input type="email" id="mail" name="mail" placeholder="exemple@gmail.com"><br>

        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe"><br>

        <label><input type="checkbox" name="se_souvenir"> Se souvenir de moi</label>
        <a href="#">Mot de passe oublie</a><br>

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="index.php?route=auth.register">S'inscrire</a></p>
</body>
</html>
