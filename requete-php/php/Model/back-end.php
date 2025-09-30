<?php
// echo "<pre>"

// print_r($_GET)
// echo "</pre>"

// SI LE PARAMETRE EXISTENT ET SONT AUTRE QUE NULL
/* La superglobale $_GET
 $_GET raprésente l'url. Il s'agit d'une superglobale, et comme toutes les superglobales, c'est un array.
 Superglobale signifie que ce tableau est disponible dans tous les contextes du script; Y compris dans l'espace local des functions.
 Dans notre exemple, les informations transitent dans l'url de la maniére suivante : ?produit=cane&prix=64&couleur=vert;
 La syntaxe de l'url est donc : http://localhost:dossier:page.php?produit=cane&prix=64&couleur=vert;
 
 Ma superglobale $_GET transforme les informations passées dans l'url et ce tableau : $_GET = [
'index1' => 'valeur1',
'index2' => 'valeur2',
'index3' => 'valeur3'
]
*/

if(isset($_GET['produit'])&& isset($_GET['couleur'])){
    echo"<div>";
    echo"<h1> Details du produit sélectionné </h1>";
    echo"<p> Article :" . htmlspecialchars($_GET["produit"]) ."</p>";
    echo"<p> La couleur :" . htmlspecialchars($_GET["couleur"]) ."</p>";
    echo"<p> Le Prix :" . htmlspecialchars($_GET["prix"]) ."</p>";
    echo"</div>";


}else{
    "<p> Ce produit est introuvable";
}
?>