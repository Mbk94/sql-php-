<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Exercice 2 — Couleurs</title>
</head>
<body>
   <?php
  // var_dump ($_GET);
  if(isset($_GET ["error"])){
echo "<p> Message d'erreur </p>";
  }
  ?>
  <h1>Exercice 2 — Couleurs</h1>
  <p>Envoie une couleur choisie via GET.</p>
  <ul>
    <li><a href="traitement.php?couleur=">Choisir rouge</a></li>
    <li><a href="traitement.php?couleur=vert">Choisir vert</a></li>
    <li><a href="traitement.php?couleur=bleu">Choisir bleu</a></li>
  </ul>
</body>
</html>
