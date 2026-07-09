<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher un trajet</title>
</head>
<body>
    <nav>
        <strong>Covoiturage</strong>
        <span>Rechercher trajet</span>
        <span>Resultat de recherche</span>
        <span>Espace passager</span>
    </nav>

    <h1>Trouver un trajet</h1>

    <form action="index.php?route=trajet.rechercher" method="post">
        <label>Ville de depart</label><br>
        <input type="text" name="depart" placeholder="ex Dakar"><br>

        <label>Ville d'arrivee</label><br>
        <input type="text" name="destination" placeholder="ex Thies"><br>

        <label>Date du trajet</label><br>
        <input type="date" name="date"><br>

        <label>Nombre de places</label><br>
        <input type="number" name="nb_places" min="1" value="1"><br>

        <button type="submit">Rechercher</button>
    </form>
</body>
</html>
