<?php require_once __DIR__ . '/../inc/haut.inc.php';
// if(!internauteEstconnecteEtAdmin()){
//     header('Location: ../vue/erreur/erreur.php?erreur=admin');
// }
if(isset($_GET['action']) && $_GET['action'] == 'modif'){
    $resultat = executeRequete("SELECT * FROM product WHERE id = :id", [':id' => $_GET['id']]);
    $produit = $resultat->fetch();

    foreach ($produit as $key => $value){
        $produit[$key] = htmlspecialchars($value,ENT_QUOTES);
    }
}
$action = isset(($_GET['action'])) && $_GET['action '] == "modif" ? BASE_URL . "admin/traitement/traitement.php" : BASE_URL . 'model/traitement.php';
?>
<h1 class="mt-4">Gestion boutique</h1>
<ul class="nav nav-tabs">
    <li><a href="./admin_list.php" class="nav-link">Affichage des produits</a></li>
    <li><a href="./ajout_modif_produit.php" class="nav-link">Ajout d'un produits</a></li>
</ul>
<?php if(isset($_GET['erreur'])){?>
    <p style="color :red;">Merci de remplir tout les champs ! </p> 
 <?php }
 if(isset($_GET['success'])){?>
<p style="color:green;">Votre produit a bien été ajouté a la base de données</p>
 <?php } ?>  
 <?php if(isset($_GET['modif']) && $_GET['modif'] == "true"  ){?>
<p style="color:green;">Votre article a bien été modifier </p>
 <?php } ?>  
 <!-- ACTION : 2 differente pages de traitement en fonction de la situation -- soit on vient de la page admin_list et on a clique sur le bouton modifié (dans ce cas on tombe sur le formulaire " "en mode " modification, sinon on est sur le formualire "en mode" creation de produit) -->
<form action="<?= $action;?>"method="post" enctype="multipart/form-data">

<!-- enctype="multipart/form-data" specifie le formulaire envoie des données binaires (correspondantes au fichier uploade) et des données texte (correspondante aux autre champ.il est obligatoire pour uploader des fichiers ) -->
 <input type="hidden" name="id" value="<?= $produit['id'];?>">
 <label for="reference">Reference</label>
 <input type="text" id="reference" name="reference">
 <label for="category">Categorie</label>
 <input type="text" id="category" name="category">
 <label for="titre">Nom du produit</label>
 <input type="text" id="title" name="title">
 <label for="Description">Description</label>
 <textarea id="description" name="description">
    </textarea>
 <label for="couleur">Couleur</label>
 <input type="color" id="color" name="color">
 <label for="taille">Taille du produit</label>
 <input type="text" id="size" name="size" value="<?= $produit['size'] ?? ''; ?>">
 <label for="public">Public Cible</label>
 <select name="public" id="public">
    <option value="<?= $produit['gender']?? 'null'; ?>">
        <?= $produit ['public'] ?? 'Gender'; ?>
    </option>
 <option value="m">Homme</option>
 <option value="f">femme</option>
 <option value="m">Mixte</option>
</select>
<label for="photo">Image du produit</label>
<input type="file" name="photo" id="photo">
<input type="hidden" name="photo_actuelle" value="<?= $produit['photo'];?>">
<label for="prix">Prix</label>
<input type="number" step="0.01" inputmode="decimal" name="price" id="price"  value=" <?=  $produit['price'] ?? 0; ?>">
<label for="prix">Stock</label>
<input type="number" id="stock" name="stock"value=" <?=  $produit['stock'] ?? 0; ?>">
<input type="submit" id="admin_ajout" name="<?=isset($_GET['action']) && $_GET['action'] == "modif" ? "admin_modif" : "admin_ajout"; ?>" value="<?= isset($_GET['action']) && $_GET['action'] == "modif" ? "Modifier le produit" : "Ajouter le produit";?>">
</form>
<?php require_once BASE_PATH . "/bas.inc.php";?>