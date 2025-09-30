<?php require_once "../inc/haut.inc.php"; ?>
<?php if(isset($_GET['email']) && $_GET['email'] =='false'){ ?>
<p style="color:red;">Identifiant ou mot de passe incorrect</p>
<?php } ?>
 
<form action="<?= BASE_URL . "model/traitement.php" ?>" method="POST">
<label for="pseudo-email">Pseudo ou email</label>
<input type="text" name="identifiant" id="pseudo-email">
<label for="password">Mot de passe</label>
<input type="password" name="password" id="password">
<input type="submit" name="submit_connexion" value="Se connecter">
</form>
 
 
<?php require_once "../inc/bas.inc.php" ?>