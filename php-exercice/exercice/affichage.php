<?php
 echo "Bonjour tout le monde ! <br>";
 print "Aujourd'hui, nous sommes le " .date("d/m")."  ! <br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body><h1>Hello World</h1>
    <?php
     echo"<p>Nous sommes au poles</p>";
     /** La différence entre echo et print est minime,
 * 
 * echo accepte plusieurs arguments séparés par des virgules (exemple : echo "Coucou je m'appelle antoine","J'aimerais dire
 * quelques mots" et ne retourne rien)
 * 
 * print n'accepte qu'un argument (une erreur apparaitra si vous tentez de mettre une virgule après) et retourne toujours
 * true (ce qui fait qu'on peut l'utiliser en valeur de variable par exemple : $vraioufaux = print "ceci est un test", la
 * valeur de vraioufaux sera true (1));
 */
$array1 = ['Louis', 20,];
print_r($array1);
echo"<br>";

$chiffre = 123;
$str = "Ciao";
var_dump(str_replace($chiffre,"", $str));
echo "<br>";
$emp = true;
$mdp = false;
echo ($emp xor $mdp) ? "bien" : "mal";    
<?php
function generateMultiplicationTable($number) {
    $table = []; // On crée un tableau vide qui va contenir les résultats

    for ($i = 1; $i <= 10; $i++) {  
        // La boucle for commence à 1 et s'arrête à 10
        // À chaque tour, $i prend une nouvelle valeur (1, 2, 3, …, 10)

        $table[] = $number * $i;  
        // On calcule la multiplication ($number * $i)
        // On ajoute le résultat dans le tableau avec $table[]
    }

    return $table; // Quand la boucle est terminée, on renvoie le tableau
}

// Exemple
print_r(generateMultiplicationTable(5));
?>

?>
</body>
</html>
