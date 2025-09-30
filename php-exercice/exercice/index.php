<?php
 echo "Hello World, Bienvenue sur mon premier script PHP";

function generateMultiplicationTable($number) {
    $table = []; 

    for ($i = 1; $i <= 10; $i++) {  
   

        $table[] = $number * $i;  
       
    }

    return $table; 
}


print_r(generateMultiplicationTable(5));


const URL_SITE = "https://www.mozilla.org";
$chemin = "/firefox";

echo  URL_SITE . $chemin ;



?>