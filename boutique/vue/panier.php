<?php require_once '../inc/haut.inc.php'; ?>
 
<?php if(!isset($_SESSION['panier'])) {?>
    <h2>Votre panier est vide !</h2>
    <a href="../index.php">Aller à la boutique</a>
<?php } else {
    foreach($_SESSION['panier'] as $panier) { ?>
 
    <div class="card" style="width: 18rem;">
  <img src="<?= BASE_URL . "assets/img/$panier[image]"; ?>" class="card-img-top" alt="<?= $panier['nom_produit']; ?>">
  <div class="card-body">
    <h5 class="card-title"><?= $panier['nom_produit']; ?></h5>
    <p class="card-text">Quantité : <?= $panier['quantite']; ?></p>
  </div>
</div>
 
<?php }
} ?>
 
 
 
 
 
<?php require_once '../inc/bas.inc.php'; ?>