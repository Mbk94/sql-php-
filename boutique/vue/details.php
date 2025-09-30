<?php require_once "../inc/haut.inc.php";
//  on appelle la fonction executerequete sauf que cette fois-ci on specifie qu'on cherche a recuperer un produit par son id (qui nous vient du parametre $_GET)
$resultat = executeRequete("SELECT * FROM product WHERE id = :id", ['id' => $_GET['id']]);
//  Select =FETCH
$produit = $resultat->fetch();
//  On echappe les données 
foreach($produit as $key => $value){
    $produit[$key] = htmlspecialchars($value);
}

?>
 
<div class="card mb-3">
    <img src="<?= BASE_URL . "assets/img/" . $produit['photo']; ?>" class="card-img-top" alt="<?= $produit['title']; ?>">
    <div class="card-body">
        <h5 class="card-title"><?= $produit['title']; ?></h5>
        <p class="card-text"><?= $produit['description']; ?></p>
        <p class="card-text"><?= number_format($produit['price'],2,",", " "); ?>€</p>
        <a href="../model/traitement.php?action=ajoutPanier&id=<?= $produit['id'];?>"><button>Ajouter au panier</button></a>
    </div>
</div>
<?php require_once  '../inc/bas.inc.php';