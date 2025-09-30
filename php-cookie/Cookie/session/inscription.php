<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="./traitement.php" method="post">
       <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
         <label for="prenom">prenom</label>
        <input type="text" id="prenom" name="prenom" required>
         <label for="email">Email</label>
        <input type="text" id="email" name="email" required>
         <label for="password">Mot de passe</label>
        <input type="text" id="password" name="password" required>
        <input type="submit" value="connexion">
      
    </form>
</body>
</html>