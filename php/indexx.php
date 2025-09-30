<!-- Ma premiere balise PHP -->
 <?php // J'ouvre ma balise PHP, ICI JE PEUX FAIRE tout le php que je veux 
 // Maintenant je ferme la balise 
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- Je  crée du HTML avec PHP dans du HTML  -->
    <?php echo  "<h1> Bienvenue sur mon SITE PHP " ?>
</body>
</html>
<?php 
// Equivalent JS : let prenom = "Rayane"
// Pour une variable PHP on utilsie $
$prenom = "Rayane";

// Un nom de variable ne commence pas par un chiffre, il peut etre composé de lettres, chiffre et _

$prenom_2;


// Les types de variable :
// String :
$prenom3 = "Nadia";
// Integer (Number)
$age = 17;
// Float 
$prix = 3.99;
//Booleens 
$estVrai = true;
$estFaux = false;
//Tableaux 
// $personnes = array ("daniel" ,28,false);
$personnes = ["Daniel" , 28 , false];
$personnesAssociatif = ["nom" => "Daniel" , "age" => 28, "estMalheureux" => false];

// Concatenation : 
$phrase1 = "Nous sommes actuellement";
$phrase2 = "12 dans cette salle ";
$phraseComplete = $phrase1 . "" . $phrase2; // Resultat : Nous sommmes actuellement 12 dans cette salle

// Longueur d'une chaine de caractere 
$phraseACalculer = "Je suis la meilleure personnes de l'univers intersideral , un peu d'ego si je peux me permettre , ca va les chevilles ?";
$longueur = strlen ($phraseACalculer); // RéSULTAT 
echo '<br>';
echo " La longueur de ma phrase est $longueur";

// Extraction de sous chaines

$phrase = "La programmation est amusante ";
// substr (La phrase dans laquelle chercher. L'index, ou on commence a chercher, l'index ou on s'arrete de chercher)
$sousPhrase = substr($phrase , 3 , 13 );

// Recherche de texte 
$texte = "Salut tout le monde";
$motRecherche = strpos ($texte,"tout");
// Retournera 6
?>

