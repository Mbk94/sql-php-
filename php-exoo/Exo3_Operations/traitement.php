<?php
/**
 * Exercice 3 — Opérations
 * Objectif : Lire a, b et op via GET, calculer le résultat côté PHP, puis rediriger vers resultat.html avec le résultat.
 *
 * Étapes :
 * 1) Récupérer a, b, op via $_GET (penser à is_numeric pour a et b).
 * 2) Autoriser seulement 'addition', 'soustraction', 'multiplication'.
 * 3) Calculer $res en fonction de op (attention aux types).
 * 4) Rediriger vers resultat.html?resultat=...&a=...&b=...&op=...
 * 5) En cas d'erreur, rediriger vers index.html?error=...
 */
$a =$_GET["a"];
$b =$_GET["b"];
$op =$_GET["op"];
if(is_numeric($a) && is_numeric($b)){
    if($op == "addition"){

        $res= $a + $b;
    }
     if($op == "soustraction"){

         $res= $a - $b;
     }
     if($op == "multiplication"){

         $res= $a * $b;
     }
     else{
        
     }
}
