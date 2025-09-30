<?php
// Je sais que je vais avoir besoin des sessions 
session_start();
// En second lieu je vais procéder a la connexion a la base de données 
$pdo = new PDO(
    'mysql:host=localhost;dbname=haribo',
    'root',
    '',
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'set NAMES utf8'
    )
);
// Ensuite : je crée ma fonction debug
function debug($param)
{
    echo '<pre>';
    var_dump($param);
    echo '<pre>';
}
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['ajout_bonbon'])) {
    $nom = $_POST['nom'] ?? '';
    $saveur = $_POST['saveur'] ?? '';
    $couleur = $_POST['couleur'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $stock = $_POST['stock'] ?? '';

    $erreur = [];
    if (!$nom && !$saveur && !$couleur && !$prix && !$stock) {
        $erreur['tout'] = "Aucun champ n'a été rempli !";
    }
    // On vérifie une par une
    /* Facons plus facile de faire la syntaxe en bas
     if($nom){
    $erreur['nom'] = "Merci de spécifier le nom du bonbon";
    }
    */
    $nom || $erreur['nom'] = "Merci de spécifier le nom du bonbon";
    $couleur || $erreur['couleur'] = "Merci de spécifier la couleur du bonbon";
    $saveur || $erreur['saveur'] = "Merci de spécifier la saveur du bonbon";
    $prix || $erreur['prix'] = "Merci de spécifier le prix du bonbon";
    $stock || $erreur['stock'] = "Merci de spécifier le stock du bonbon";

    if (!empty($erreur)) { // marche aussi avec $erreur
        $link = "Location: ../vue/formulaire_bonbon.php?erreur=true&";
        // Foreach (Pour chacune des erreur dans mon tableau $erreur (parce que si on arrive ici, c'est forcement que $erreur n'est pas vide ))
        foreach ($erreur as  $key => $value) {
            // $link .= (on rajoute a la fin de la chaine de $link une autre chaine.) avec une ternaire qui dit que so la clé du tableau est différente de la derniere cle du tableau, alors on ajoute le nom de la clé valeur et un &, sinon juste la clé et sa valeur.

            // Exemple : Location: ../vue/formulaire_bonbon.php?erreur=true&nom=merci de specifier le nom du bonbon&saveur=Merci de spécifier la saveur du bonbon
            $link .= $key !== array_key_last($erreur) ? "$key=" .
                rawurlencode($value) . "&" : "$key=" . rawurlencode($value);
        }
        header($link);
        exit;
    }
    // Mainteant qu'on a vérifié toutes nos variable, on va pouvoir les envoyer dans la base de données avec les requétes sql (grace a notre variable $pdo)
     $requete = $pdo->prepare("INSERT INTO bonbon(nom,saveur,couleur,prix,stock) VALUES(':nom' , ':saveur' , ':couleur' , ':prix' , ':stock')");
     $requete->execute([':nom' => $nom,':saveur' => $saveur,':couleur' => $couleur,':prix' => $prix,':stock' => $stock]);
     // 2eme façon
    // $requete = $pdo->prepare("INSERT INTO bonbon(nom,saveur,couleur,prix,stock) VALUES (?,?,?,?,?");
 
      $requete->execute([$nom,$saveur,$couleur,$prix,$stock]);
 
    // $requete->bindValue(':nom',$nom);
   
    // $requete->execute();
    // $requete = $pdo->prepare("INSERT INTO bonbon(nom,saveur,couleur,prix,stock) VALUES (':nom',':saveur',':couleur',':prix',':stock')");
   
   
    // $requete->bindParam(':nom',$nom);
 
    // $requete->execute();
   
 
     $requete = $pdo->prepare("INSERT INTO bonbon(nom,saveur,couleur,prix,stock) VALUES (?,?,?,?,?)");
     $resultat = $requete->execute([$nom,$saveur,$couleur,$prix,$stock]);
     if(!$resultat){
        $erreur = new Exception();
        echo $erreur->getMessage();
     }
     header("Location: ../vue/confirmation.php");
     exit;
 
}
$requete = $pdo->query("SELECT * FROM bonbon");
 $res = $requete->fetchAll();


// $requete = $pdo->query("UPDATE  bonbon SET saveur = 'pommes' , couleur='jaune' WHERE saveur = 'noir'");

if($res){

    $_SESSION['bonbons'] = $res;
}
header('Location ../vue/produits.php');
