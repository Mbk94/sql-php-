<?php require_once '../inc/haut.inc.php'; ?> 

<h1>Page d'inscription</h1>
<form action="<?= BASE_URL . "model/traitement.php";?>"method="post" >
 <label for="gender">Civilité</label>
 <select name="gender" id="gender">
    <option value="m">Homme</option>
    <option value="f">Femme</option>
 </select>
 <label for="Nom">Nom</label>
 <input type="text" id="nom" name="lastname">
 <label for="prenom">Prenom</label>
 <input type="text" id="prenom" name="firstname">
 <label for="username">Pseudo</label>
 <input type="text" id="username" name="username">
 <label for="email">Email</label>
 <input type="email" id="email" name="email">
 <label for="password">Mot de passe</label>
 <input type="password" id="password" name="password">
 <label for="adresse">Adresse postale</label>
 <input type="text" id="adresse" name="adresse">

<label for="city">Ville</label>
 <input type="text" id="city" name="city">
 <label for="code">Code postale</label>
 <input type="text" name="code" id="zip_code">
 <button type="submit" name="inscription_submit">Envoyer</button>
<?php require_once   '../inc/bas.inc.php'; ?>