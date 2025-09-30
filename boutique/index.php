<?php require_once 'inc/haut.inc.php'; 
// On appelle la fonction executeRequete (qui se trouve dans fonction.inc.php), avec la requete SELECT * FROM product (on veut chaque ligne de la table product)
$resultat = executeRequete("SELECT * FROM product");
// RAPPEL : SELECT = FETCH (on ne peux pas traiter des données avant de les avoir fetch elle sont inutilisables)
$produits = $resultat->fetchAll();
// on boucle sur le tableau produits dont less values sont des tableaux elles meme
// &$value est un tableau egalement , je boucle donc sur ce tableau en récupérant les clés (id,reference,category etc) 
foreach($produits as $value){
    foreach($value as $key => $val){
        // $value (chaque tableau qui contient mes produit)[$key] = chaque cle de mon tableau ('id' , 'reference' etc ) = les nouvelles valeur sont les meme mais passés par la fonctions htmlspecialchars
        $value[$key] = htmlspecialchars($val,ENT_QUOTES);
    }
}
unset($value);
?>
<?php  if(isset($_GET['connexion']) && $_GET['connexion'] == 'true' ){ ?>
 <h2>Bienvenue  <?= $_SESSION['membres']['lastname'];?> <?= $_SESSION['membres']['firstname'];?>,Vous etes bien connecté</h2> 
<?php } ?>  
    
<!-- Je boucle sur mon tableau nettoyé (il est passé htmlspecialchars), a chaque tour ce  boucle, une carte contenant mes produits sera générée -->
   <div class="container d-flex justify-content-around"> 
       
       <?php foreach($produits as $value){ ?>
<div class="card" style="width: 18rem;">
    <img src="<?= BASE_URL . 'assets/img/' . $value['photo']; ?>" class="card-img-top" alt="..."<?= $value['description'];?>>
    <div class="card-body">
        <h5 class="card-title"><?= $value['title'];?></h5>
        <p class="card-text"><?= number_format($value['price'],2,",","") ;?>€</p>
        <!-- Je passe l'id du produit en parametre d'url pour l'envoyer a la page details  -->
        <a href="<?= BASE_URL . "vue/details.php?id=$value[id]"; ?>" class="btn btn-primary">Voir l'article en detail</a>
    </div>
</div>
<?php } ?>
   </div>
<?php

require_once 'inc/bas.inc.php'; ?>