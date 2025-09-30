<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Exercice 1 — Bonjour</title>
</head>
<body>
  <?php
  // var_dump ($_GET);
  if(isset($_GET ["error"])){
echo "<p> Message d'erreur </p>";
  }
  ?>
  <h1>Exercice 1 — Bonjour</h1>
  <p>Clique un des liens pour envoyer un prénom via <code>GET</code> vers <code>traitement.php</code>.</p>
  <ul>
    <li><a href="traitement.php">Dire bonjour à Alice</a></li>
    <li><a href="traitement.php?prenom=Bob">Dire bonjour à Bob</a></li>
    <li><a href="traitement.php?prenom=Charlie">Dire bonjour à Charlie</a></li>
  </ul>
</body>
</html>
