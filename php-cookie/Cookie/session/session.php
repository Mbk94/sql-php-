<?php
session_start();
// Les sessions 
// Qu'est ce qu'une session :
// Une session est un mecanisme qui permet de stocker des informations varaible d'une page a lautre pour un utilisateur precis
/* Lorsqu'une session est demarée, PHP crée un fichier temporaire sur le serveur, associé a un identifiant unique (généralement stocké dans un cookie nommé 'PHPSESSID').
Ce fichier contient les informations que l'on souhaite garder pendant toute la  durée de la session (Généralement le temps que l'utilisateur reste connecté.)    
Comment demarrer une session ?
Pour utiliser une session, la premiere chose a faire  est de la demarrer. Pour cela, nous avons la fonction 'session_start()'.
Cette fonction doit etre appelée au tout de debut du script, avant que n'importe quel bout de code ne puisse etre lu.
NB: SI une session est deja en cours, mettre 'session_start()' dans une nouvelle page ne creera pas de nouvelle session,mais réutilisera l'identifaint de la session deja existant stockée sur le serveur . 
Comment stocker les données dans une session 
Les données sont stockées dans une session en utilisant la supergloblale $_SESSION, qui est comme $_POST ou $_GET un tableau associatif.

*/
// On va stocker quelque informations :
$_SESSION['prenom'] = 'Rayane';
$_SESSION['age'] = 25;
$_SESSION['est_majeur'] = true;
print_r($_SESSION);
/* Les données sont stocker dans $_SESSION restent accesible tant que la session reste active  
     Recuperer les données de la session :
     Maintenant qu'on a stocké les informations dans notre session, nous allons les afficher sur le navigateur (Cela ne fonctionnera Que si sesssion_start() a été appelé)
    */
echo "Prénom :" . htmlspecialchars($_SESSION['prenom']) . '<br>';
echo "Age :" . htmlspecialchars($_SESSION['age']) . '<br>';
/* Attention !! Toujours vérifier l'existence des données dans une session 
    Avant d'accéder a une donnée de session , les bonnes pratiques veulent que nous vérifions si elle existe deja. */
if (isset($_SESSION['prenom'])) {
    echo "Prénom :" . htmlspecialchars($_SESSION['prenom']) . '<br>';
} else {
    echo "Le prenom n'est pas défini dans la session, la clé n'existe pas !";
}
// Verification avec une fausse clé
if (isset($_SESSION['est_mineur'])) {
    echo '$_SESSION[est_mineur] existe bien';
} else {
    echo '$_SESSION[est_mineur] n\'existe pas !';
}
 /* Modifier ou supprimer des données de session
 MODIFIER UNE SESSION
 Pour modifier les données d'une session, on va simplement recuperer la clé de la session viséee et lui attribuer une nouvelle valeur. Il faudra modifier chauqe clé séparement si vous voulez changer toutes les données de session .  */
 $_SESSION['prenom'] = "Bilel";
 echo htmlspecialchars($_SESSION['prenom']);
 print_r($_SESSION);
 // Nb : nous venons ré ffecter une valeur. L'ancien prenom reste inchangé dans l'affichage précédent, mais $_SESSION['prenom'] vaudra maintenant Antoine et non plus jeremy ;
 unset($_SESSION['age']);
//  if(isset($_SESSION)){
//     echo "Elle n'a pas été supprimée";
//  } else {
//     echo "Elle a été supprimée";
//  }
 echo isset($_SESSION['age']) ? "elle n'a pas été supprimée " : "Elle a etait supprimée";
 echo'<br>';
 /* Comment détruire totalement la session 
 Pour detruire une session entiére, y compris les donnnées qu'elle conserve, on utilse la fonctions 'session_destroy()'. 
 Ceete commande ne prendre effet qu'a la fin du script, ce qui fait que vous devrez recharger la page pout voir si ca a fonctionné. 
 Cependant meme si elle n'a d'effet qu'a la fin du script, les données de la session sont immédiatement rendues inacessibles par le script. */
 session_destroy();
 echo '<br> <a href="./deconnexion.php"> Vidage de session </a>';
 // Nb : Notons que session_destroy() ne supprimera pas automatiquement les cookies du client. Si vous voulez la detruire, vous devez le faire manuellement.

