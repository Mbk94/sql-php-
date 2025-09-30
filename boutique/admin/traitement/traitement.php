<?php require_once "../../inc/init.inc.php";
// Supression de la base de données du produit choisi

if (isset($_GET['action']) && $_GET['action'] == "supp") {
    // On récupere le produit grace a l'id récupéré dans $_GET['id']
    $resultat = executeRequete("SELECT photo FROM product WHERE id = :id", [':id' => $_GET['id']]);
    // Qui dit select dit fetch (on transforme le resultat de la requete en tableau associatif)
    $img = $resultat->fetch();
    // si la clé photo a une valeur dans $img (en gros s'il a trouvé le nom de l'image dans la BDD)
    if ($img['photo']) {
        // On va chercher dans notre dossier image l'image qui correspont au pproduit recupéré
        $filePatch = '../../assets/img' . $img['photo'];
        // file-exists = si le fichier a été trouvé dans le chemin $filePath
        if (file_exists($filePatch)) {
            // On supprime l'image avec unlink !
            unlink($filePatch);
        }
    }
    // On execute une requete DELETE du produit (on supprime le produit de la base de données)
    executeRequete("DELETE FROM product WHERE id = :id", [':id' => $_GET['id']]);
}
// oN REDIRIGE AVEC LE PARAMETRE SUPP QUI EST TRUE 
header('Location: ../admin_list.php?supp=true') ;
    exit;

if(isset($_GET['action']) && $_GET['action'] == "modif") {
    header('Location: ../ajout_modif_produit.php?action=modif&id=' .  $_GET['id']);
    exit;
}
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['admin_modif'])){
    // ici on récupere l'input hidden qui contient le nom de la photo actuellement dans la base de données (au cas ou elle n'est pas modifier )
    $photo = $_POST['phot_actuelle'];
    //  Si la taille de l'image dans $_FILES est supérieure à 0 (c'est qu'il y'a une image) et donc qu'on cherche à remplacer l'image du produit
    if($_FILES['photo']['size'] == 0){
        // On récupère le nom de l'image stockée dans le dossier temporaire
  $tmp = $_FILES['photo']['tmp_name'];
  // On récupère le nom de l'image stockée dans le dossier temporaire
  $move = move_uploaded_file($tmp,'../assets/img' . $_FILES ['photo'] ['name'] );
  if($move){
    $filePatch = '../../assets/img' . $photo;
    if(file_exists($filePatch)){
        unlink($filePatch);
    }
  }
  $photo = $_FILES['photo']['name'];
    }
    executeRequete("UPDATE product SET reference = :reference, category = :cat,title=:tit,description=desc,color= :color,size = :size, public :public, photo = :photo, price = :price, stock = :stock WHERE id =:id",[
        ':reference' => $_POST['reference'],
         ':cat' => $_POST['category'],
          ':tit' => $_POST['title'],
           ':desc' => $_POST['description'],
            ':color' => $_POST['color'],
             ':size' => $_POST['size'],
              ':public' => $_POST['public'],
              ':photo' => $photo,

               ':price' => $_POST['price'],
                ':stock' => $_POST['stock'],
                 ':id' => $_POST['id'],
                   

    ]);
    header("Location: ../ajout_modif_produit.php?modif=true");

}
