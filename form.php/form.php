<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulaire d'inscription</h1>
    <?php
    if(isset($_GET["erreur"])&& $_GET["erreur"]=="vide"){
        echo "<p> Merci de remplir ce champ<p>";
    } 

     if(isset($_GET["erreur"])&& $_GET["erreur"]=="email"){
        echo "<p> Merci de remplir un vrai Adresse email<p>";
    } 
     if(isset($_GET["erreur"])&& $_GET["erreur"]=="password"){
        echo "<p> Merci de remplir un vrai mot de passe>";
    } 
    //  if(isset($_GET["error"])&& $_GET["error"]=="email"){
    //     echo "<p> Trop de caractere </p>";
    // } 
   
$ville = "Paris.";
$ville = strtoupper($ville);
echo $ville;
//  header('Location: ./resultat.php?');
//  exit;
//   echo "<h1>Ville !</h1>";


?>
    
    <form action="./traitement.php" method="post">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php if(!empty($_POST['email'])){ echo htmlspecialchars($_POST["email"]); 

        }  ?>" required>
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
        <label for="ville">Ville</label>
        <input type="ville" id="ville" name="ville" value="<?php if(!empty($_POST['ville'])){ echo  $_POST["ville"]; 

        }  ?>" required>
        <input type="submit" value="connexion">

    </form>
   
</body>
</html>