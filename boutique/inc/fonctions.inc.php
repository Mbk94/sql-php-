<?php
function debug($param)
{
    echo'<pre>';
    var_dump($param);
    echo'<pre>';
}

// FONCTIONS MEMBRE
function internauteEstconnecte(){
    if(isset($_SESSION['membre'])){
        return true;
    }
    return false;
    // return((isset($_SESSION['membre']));
}
// Fonction qui indique si le membre est un administrateur et est connecté
 function internauteEstconnecteEtAdmin(){
    if(internauteEstconnecte()&& $_SESSION['membre']['admin']){
         return true;
    }
     return false;
 }
 // FONCTIONS REQUETE 
 function executeRequete( string $requete, array $param = [])    {

global $pdo; // PERMET D'avoir accés (a l'interieur de la fonction a la variable $pdo defini dans l'espace global (a l'exterieur de la fonction))
$resultat = $pdo->prepare($requete); // On prepare la requete fournie lors de l'appel a la fonction 
$resultat->execute($param); // On execute en liant les marqueurs aux valeurs qui se trouvent dans le tableau $param fourni lors de l'appel a la fonction 
return $resultat; // on retourne l'objet PDOSTATEMENT a l'endroit ou la fonction execute requete est appelée
 }