<?php require_once "../inc/haut.inc.php";
 
$resultat = executeRequete("SELECT * FROM product");
$produits = $resultat->fetchAll();
 
foreach($produits as $value){
    foreach($value as $key => $v){
        $value[$key] = htmlspecialchars($v, ENT_QUOTES);
    }
}
 
?>
 
<table>
    <thead>
        <th>Image</th>
        <th>ID</th>
        <th>Reference</th>
        <th>Categorie</th>
        <th>Nom du produit</th>
        <th>Description</th>
        <th>Couleur</th>
        <th>Taille</th>
        <th>Public ciblé</th>
        <th>Prix</th>
        <th>Stock disponible</th>
          <th>Modifier</th>
        <th>Supprimer</th>
    </thead>
    <tbody>
       <?php foreach ($produits as $p) { ?>
            <tr>
                <td><img style="width: 100px;" src="<?= BASE_URL . 'assets/img/' . $p['photo']; ?>" alt="<?= $p['title']; ?>">
                </td>
                <td><?= $p['id']; ?></td>
                <td><?= $p['reference']; ?></td>
                <td><?= $p['category']; ?></td>
                <td><?= $p['title']; ?></td>
                <td><?= mb_strimwidth($p['description'],0,20,'...'); ?></td>
                <td style="background-color: <?= $p['color']; ?>"><?= $p['color']; ?></td>
                <td><?= $p['size']; ?></td>
                <td><?= $p['public']; ?></td>
                <td><?= $p['price']; ?></td>
                <td><?= $p['stock']; ?></td>
                <td><a href="./traitement/traitement.php?action=modif&id=<?= $p['id']; ?>">Modifier</a></td>
                <td><a href="./traitement/traitement.php?action=supp&id=<?= $p['id']; ?>">Supprimer</a></td>
            </tr>
        <?php } ?>
       
    </tbody>
</table>
 
 
 
 
 
<?php require_once "../inc/bas.inc.php"; ?>